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
import LessonChosenForm from "@/backend/edu_courses/LessonChosenForm";
import {
  createLesson,
  createLessonSection,
  getLessonsBySectionId,
  updateLessonOrder,
  deleteLesson,
} from "@/api/lessonApi";
import { IconGripVertical } from "@tabler/icons-react";

const LessonSortableItem = ({ index, lesson }) => {
  const { attributes, listeners, setNodeRef, transform, transition } =
    useSortable({
      id: lesson.id,
    });

  const style = {
    transform: CSS.Transform.toString(transform),
    transition,
  };

  return (
    <Card
      ref={setNodeRef}
      style={style}
      withBorder
      radius="md"
      shadow="xs"
      sx={{ marginBottom: 8 }}
    >
      <Group align="center" justify="flex-start">
        <ThemeIcon
          variant="white"
          {...attributes}
          {...listeners}
          style={{ cursor: "grab" }}
        >
          <IconGripVertical style={{ width: "70%", height: "70%" }} />
        </ThemeIcon>
        <Group align="center" justify="space-between">
          <Text>
            <span className="label-baihoc">{`Bài ${index + 1}:`}</span>{" "}
            {`${lesson.lesson_title || "Chưa có tiêu đề"}`}
          </Text>
          <Button
            color="red"
            variant="outline"
            size="xs"
            onClick={() => handleDeleteLesson(lesson.id)}
          >
            Xóa
          </Button>
        </Group>
      </Group>
    </Card>
  );
};

export default LessonSortableItem;