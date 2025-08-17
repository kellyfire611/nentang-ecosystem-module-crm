import { BrowserRouter, Routes, Route, Navigate } from "react-router-dom";
import BackendLayout from "@/backend/BackendLayout";

import CourseList from "@/backend/edu_courses/CourseList";
import CourseCreate from "@/backend/edu_courses/CourseCreate";
import CourseEdit from "@/backend/edu_courses/CourseEdit";
import SectionList from "@/backend/edu_courses/SectionList";

const getBasePath = () => {
  const pathname = window.location.pathname;
  // Regex để bắt phần đến "/react"
  const match = pathname.match(/^(\/app\/admin\/edu\/[^\/]+\/react)/);
  return match ? match[1] : "/";
};

export default function EduApp() {
  const basename = getBasePath();

  return (
    <BrowserRouter basename={basename}>
      <Routes>
        <Route path="/" element={<BackendLayout />}>
          {/* Courses */}
          <Route path="/courses" element={<CourseList />} />
          <Route path="/courses/create" element={<CourseCreate />} />
          <Route path="/courses/edit/:id" element={<CourseEdit />} />
          <Route path="/courses/:courseId/sections" element={<SectionList />} />

          {/* Redirect mặc định */}
          <Route path="/" element={<CourseList />} />
        </Route>
      </Routes>
    </BrowserRouter>
  );
}
