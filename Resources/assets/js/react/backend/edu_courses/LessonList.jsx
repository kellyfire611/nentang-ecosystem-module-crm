import React, { useState, useEffect, useRef } from "react";
import { DndContext, closestCenter } from "@dnd-kit/core";
import {
  SortableContext,
  useSortable,
  arrayMove,
  verticalListSortingStrategy,
} from "@dnd-kit/sortable";
import { CSS } from "@dnd-kit/utilities";
import { Button, Card, Group, Text, ThemeIcon } from "@mantine/core";
import { modals } from "@mantine/modals";
import LessonForm from "./LessonForm";
import LessonSortableItem from "./LessonSortableItem";
import LessonChosenForm from "@/backend/edu_courses/LessonChosenForm";
import {
  createLesson,
  createLessonSection,
  getLessonsBySectionId,
  updateLessonOrder,
  deleteLesson,
} from "@/api/lessonApi";
import { IconGripVertical } from "@tabler/icons-react";
import useApi from "@/hooks/useApi";

const LessonList = ({ sectionId, courseId }) => {
  console.log("LessonList render", sectionId);
  const section_lessonApi = useApi();

  const [lessons, setLessons] = useState([]);
  const prevSectionId = useRef();

  useEffect(() => {
    // Nếu sectionId không đổi, không fetch lại
    if (prevSectionId.current === sectionId) return;
    prevSectionId.current = sectionId;

    const fetchLessons = async () => {
      try {
        // const res = await getLessonsBySectionId(sectionId);
        // setLessons(res.result.lessons);

        const res = await sectionApi.get(
          "api.edu.edu_course_sections.by.course_id",
          { course_id: courseId },
          {
            setState: false,
          },
        );
        console.log(">>>>>>>>>>>>>>>> sectionApi", sectionApi);
        console.log(">>>>>>>>>>>>>>>> res", res);
        setSections(res.result);
        setCourse(res.course);
      } catch (error) {
        console.error("Error fetching lessons:", error);
      }
    };
    fetchLessons();
  }, [sectionId]);

  const handleDeleteLesson = async (lessonId) => {
    try {
      await deleteLesson(lessonId);
      setLessons(lessons.filter((lesson) => lesson.id !== lessonId));
    } catch (error) {
      console.error("Error deleting lesson:", error);
    }
  };

  const handleDragEnd = async (event) => {
    const { active, over } = event;
    if (!over || active.id === over.id) return;

    const oldIndex = lessons.findIndex((lesson) => lesson.id === active.id);
    const newIndex = lessons.findIndex((lesson) => lesson.id === over.id);

    const reorderedLessons = arrayMove(lessons, oldIndex, newIndex).map(
      (lesson, index) => {
        if (lesson.order !== index + 1) {
          return { ...lesson, order: index + 1 };
        }
        return lesson; // Giữ nguyên object nếu không thay đổi
      },
    );

    setLessons(reorderedLessons);
  };

  const handleSave = async () => {
    try {
      const payload = lessons.map((lesson, index) => ({
        lesson_id: lesson.id,
        order: index + 1,
      }));

      await lessonApi.post("api.edu.edu_lessons.bulk_update_order", {
        lessons: payload,
      });

      modals.open({
        title: "Thành công",
        children: <Text>Cấu hình đã được lưu!</Text>,
        onClose: () => navigate("/"),
      });
    } catch (error) {
      console.error("Error saving configuration:", error);
    }
  };

  const openLessonChosenModal = () => {
    console.log(">>>>>>>>>> openLessonChooser");
    modals.open({
      title: "Chọn bài học",
      size: "100%",
      children: (
        <LessonChosenForm
          onSubmit={(selectedLessons) => {
            // Thêm vào danh sách
            console.log(">>>>>>>> lessons hiện tại", lessons);
            console.log(">>>>>>>> selected lessons hiện tại", selectedLessons);
            setLessons([...lessons, ...selectedLessons]);

            modals.closeAll();
          }}
        />
      ),
    });
  };

  return (
    <div>
      <DndContext collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
        <SortableContext
          items={lessons.map((lesson) => lesson.id)}
          strategy={verticalListSortingStrategy}
        >
          {lessons.map((lesson, index) => (
            <LessonSortableItem index={index} key={lesson.id} lesson={lesson} />
          ))}
        </SortableContext>
      </DndContext>

      <Button
        variant="outline"
        onClick={(e) => {
          e.stopPropagation(); // ⚠️ ngăn chặn sự kiện lan ra ngoài
          openLessonChosenModal();
        }}
        mt="sm"
      >
        Chọn Bài học
      </Button>
      <Button color="green" onClick={handleSave}>
        Lưu
      </Button>
    </div>
  );
};

export default React.memo(LessonList, (prevProps, nextProps) => {
  return (
    prevProps.sectionId === nextProps.sectionId &&
    prevProps.courseId === nextProps.courseId
  );
});
