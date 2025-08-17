import axios from 'axios';
import { route } from "ziggy-js";
import { Ziggy } from '@/ziggy.js';

// Tạo khóa học mới
export const createCourse = async (courseData) => {
  try {
    const response = await axios.post(route('api.edu.edu_courses.store', undefined, false, Ziggy), courseData);
    return response.data;
  } catch (error) {
    console.error('Error creating course:', error);
    throw error;
  }
};

// Lấy thông tin khóa học theo ID
export const getCourse = async (courseId) => {
  try {
    const response = await axios.get(route('api.edu.edu_courses.show', courseId, false, Ziggy));
    return response.data;
  } catch (error) {
    console.error('Error fetching course:', error);
    throw error;
  }
};

// Lấy danh sách tất cả khóa học
export const getCourses = async () => {
  try {
    const response = await axios.get(route('api.edu.edu_courses.index', undefined, false, Ziggy));
    return response.data;
  } catch (error) {
    console.error('Error fetching courses:', error);
    throw error;
  }
};

// Cập nhật thông tin khóa học
export const updateCourse = async (courseId, courseData) => {
  try {
    const response = await axios.put(route('api.edu.edu_courses.update', courseId, false, Ziggy), courseData);
    return response.data;
  } catch (error) {
    console.error('Error updating course:', error);
    throw error;
  }
};

// Xóa khóa học (xóa mềm)
export const deleteCourse = async (courseId) => {
  try {
    const response = await axios.delete(route('api.edu.edu_courses.destroy', courseId, false, Ziggy));
    return response.data;
  } catch (error) {
    console.error('Error deleting course:', error);
    throw error;
  }
};