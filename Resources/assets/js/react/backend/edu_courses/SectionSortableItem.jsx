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
  Accordion,
} from "@mantine/core";
import { modals } from "@mantine/modals";
import SectionForm from "./SectionForm";
import LessonList from "./LessonList";
import { IconGripVertical, IconPlus } from "@tabler/icons-react";

import useApi from "@/hooks/useApi";

const SectionSortableItem = ({ section, index, courseId }) => {
  const { attributes, listeners, setNodeRef, transform, transition } =
    useSortable({
      id: section.id,
    });

  const style = {
    transform: CSS.Transform.toString(transform),
    transition,
  };

  return (
    <Accordion
      defaultValue="Apples"
      chevron={<IconPlus />}
    >
      <Accordion.Item value={String(section.id)} ref={setNodeRef} style={style}>
        <Accordion.Control>
          <Group position="apart" align="center">
            <Group>
              <ThemeIcon
                variant="white"
                {...attributes}
                {...listeners}
                style={{ cursor: "grab" }}
              >
                <IconGripVertical style={{ width: "70%", height: "70%" }} />
              </ThemeIcon>
              <Text weight={500}>
                <span className="label-chuong">{`Chương ${section.order || index + 1}:`}</span>{" "}
                {section.section_title || "Chưa có tiêu đề"}
              </Text>
            </Group>
            <Button
              color="red"
              size="xs"
              onClick={(e) => {
                e.stopPropagation();
                handleDeleteSection(section.id);
              }}
            >
              Xóa
            </Button>
          </Group>
        </Accordion.Control>
        <Accordion.Panel>
          <LessonList sectionId={section.id} courseId={courseId} />
        </Accordion.Panel>
      </Accordion.Item>
    </Accordion>
  );
};

export default SectionSortableItem;
