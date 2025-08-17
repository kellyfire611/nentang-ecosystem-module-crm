import { useState, useEffect } from "react";
import { useNavigate, useParams } from "react-router-dom";
import { DndContext, closestCenter } from "@dnd-kit/core";
import {
  SortableContext,
  useSortable,
  arrayMove,
  verticalListSortingStrategy,
} from "@dnd-kit/sortable";
import { CSS } from "@dnd-kit/utilities";
import {
  Button,
  Card,
  Group,
  Stack,
  Text,
  Title,
  ThemeIcon,
} from "@mantine/core";
import { modals } from "@mantine/modals";
import SectionForm from "./SectionForm";
import LessonList from "./LessonList";
import SectionSortableItem from "./SectionSortableItem";
import { IconGripVertical } from "@tabler/icons-react";

import useApi from "@/hooks/useApi";

const SectionList = () => {
  const { courseId } = useParams();
  const sectionApi = useApi();

  const [course, setCourse] = useState([]);
  const [sections, setSections] = useState([]);
  const navigate = useNavigate();

  useEffect(() => {
    const fetchSections = async () => {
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
    };
    fetchSections();
  }, [courseId]);

  const addSection = async (sectionData) => {
    try {
      console.log(">>>>>>>>> sectionData trong addSection", sectionData);
      setSections([...sections, sectionData]);
    } catch (error) {
      console.error("Error creating section:", error);
    }
  };

  const handleDeleteSection = async (sectionId) => {
    try {
      await deleteSection(sectionId);
      setSections(sections.filter((section) => section.id !== sectionId));
    } catch (error) {
      console.error("Error deleting section:", error);
    }
  };

  const handleDragEnd = async (event) => {
    const { active, over } = event;
    if (!over || active.id === over.id) return;

    const oldIndex = sections.findIndex((section) => section.id === active.id);
    const newIndex = sections.findIndex((section) => section.id === over.id);

    const reorderedSections = arrayMove(sections, oldIndex, newIndex).map(
      (section, index) => {
        if (section.order !== index + 1) {
          return { ...section, order: index + 1 };
        }
        return section; // Giữ nguyên object nếu không thay đổi
      },
    );

    setSections(reorderedSections);
  };

  const handleSave = async () => {
    try {
      const payload = sections.map((section, index) => ({
        section_id: section.id,
        order: index + 1,
      }));

      await sectionApi.post("api.edu.edu_course_sections.bulk_update_order", {
        sections: payload,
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

  const openSectionFormModal = () => {
    modals.open({
      title: "Thêm Section mới",
      children: (
        <SectionForm
          courseId={courseId}
          onSectionCreated={addSection}
          onSubmitted={() => modals.closeAll()}
        />
      ),
      size: "lg",
    });
  };

  return (
    <Stack spacing="md">
      <Group>
        <Button onClick={openSectionFormModal}>Thêm Section</Button>
        <Button color="green" onClick={handleSave}>
          Lưu
        </Button>
      </Group>
      <Group position="apart" align="center">
        <Title order={2}>
          Cấu hình Khóa học: #{courseId} - 
          {course?.course_title}
        </Title>
        <Button color="gray" onClick={() => navigate("/")}>
          Quay lại
        </Button>
      </Group>
      <DndContext collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
        <SortableContext
          items={sections.map((section) => section.id)}
          strategy={verticalListSortingStrategy}
        >
          {sections.map((section, index) => (
            <SectionSortableItem index={index} key={section.id} section={section} courseId={courseId} />
          ))}
        </SortableContext>
      </DndContext>
    </Stack>
  );
};

export default SectionList;
