import axios from "axios";
import { route } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";

// Tạo bài học mới
export const createLesson = async (lessonData) => {
  try {
    const response = await axios.post(route('api.edu.edu_lessons.store', undefined, false, Ziggy), lessonData);
    return response.data;
  } catch (error) {
    console.error("Error creating lesson:", error);
    throw error;
  }
};

// Tạo liên kết giữa section và bài học
export const createLessonSection = async (lessonSectionData) => {
  try {
    const response = await axios.post(
      route('api.edu.edu_lessons.mapping_to_sections', undefined, false, Ziggy),
      lessonSectionData,
    );
    return response.data;
  } catch (error) {
    console.error("Error creating lesson-section link:", error);
    throw error;
  }
};

// Lấy danh sách bài học theo sectionId
export const getLessonsBySectionId = async (sectionId) => {
  try {
    const response = await axios.get(
      route('api.edu.edu_lessons.by.section_id', sectionId, false, Ziggy),
    );
    return response.data;
  } catch (error) {
    console.error("Error fetching lessons:", error);
    throw error;
  }
};

// Cập nhật thứ tự bài học trong section
export const updateLessonOrder = async (lessonId, sectionId, order) => {
  try {
    const response = await axios.put(route('api.edu.edu_lessons.update', undefined, false, Ziggy), {
      section_id: sectionId,
      order_number: order,
    });
    return response.data;
  } catch (error) {
    console.error("Error updating lesson order:", error);
    throw error;
  }
};

// Cập nhật thông tin bài học
export const updateLesson = async (lessonId, lessonData) => {
  try {
    const response = await axios.put(
      route('api.edu.edu_lessons.update', undefined, false, Ziggy),
      lessonData,
    );
    return response.data;
  } catch (error) {
    console.error("Error updating lesson:", error);
    throw error;
  }
};

// Xóa bài học
export const deleteLesson = async (lessonId) => {
  try {
    const response = await axios.delete(route('api.edu.edu_lessons.destroy', undefined, false, Ziggy));
    return response.data;
  } catch (error) {
    console.error("Error deleting lesson:", error);
    throw error;
  }
};
