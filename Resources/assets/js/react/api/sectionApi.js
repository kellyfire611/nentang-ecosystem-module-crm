import axios from "axios";
import { route } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";

// Tạo section mới
export const createSection = async (sectionData) => {
  try {
    const response = await axios.post(route('api.edu.edu_course_sections.store', undefined, false, Ziggy), sectionData);
    return response.data;
  } catch (error) {
    console.error("Error creating section:", error);
    throw error;
  }
};

// Lấy danh sách section theo courseId
export const getSectionsByCourseId = async (courseId) => {
  try {
    const response = await axios.get(route('api.edu.edu_course_sections.by.course_id', courseId, false, Ziggy));
    return response.data;
  } catch (error) {
    console.error("Error fetching sections:", error);
    throw error;
  }
};

// Cập nhật thứ tự section
export const updateSectionOrder = async (sectionId, order) => {
  try {
    const response = await axios.put(route('api.edu.edu_course_sections.by.course_id', courseId, false, Ziggy), {
      section_order: order,
    });
    return response.data;
  } catch (error) {
    console.error("Error updating section order:", error);
    throw error;
  }
};

// Cập nhật thông tin section
export const updateSection = async (sectionId, sectionData) => {
  try {
    const response = await axios.put(
      `${API_URL}/sections/${sectionId}`,
      sectionData,
    );
    return response.data;
  } catch (error) {
    console.error("Error updating section:", error);
    throw error;
  }
};

// Xóa section
export const deleteSection = async (sectionId) => {
  try {
    const response = await axios.delete(`${API_URL}/sections/${sectionId}`);
    return response.data;
  } catch (error) {
    console.error("Error deleting section:", error);
    throw error;
  }
};
