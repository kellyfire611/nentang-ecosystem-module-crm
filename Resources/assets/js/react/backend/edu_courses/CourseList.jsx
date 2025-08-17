import React, { useEffect, useState } from "react";
import { Link } from "react-router-dom";
import { notifications } from "@mantine/notifications";
import useApi from "@/hooks/useApi";

export default function CourseList() {
  const courseApi = useApi();

  useEffect(() => {
    courseApi.get("api.edu.edu_courses.index", null, {
      showSuccessMessage: "Đã load danh sách khóa học thành công!",
    });
  }, []);

  return (
    <div>
      <h1>Danh sách khóa học</h1>
      <table className="table table-bordered">
        <thead>
          <tr>
            <th>ID</th>
            <th>Tên khoá học</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          {courseApi.data?.map((c) => (
            <tr key={c.id}>
              <td>{c.id}</td>
              <td>{c.course_title}</td>
              <td>
                <Link
                  to={`/courses/edit/${c.id}`}
                  className="btn btn-sm btn-warning me-2"
                >
                  Sửa
                </Link>
                <button
                  onClick={() => handleDelete(c.id)}
                  className="btn btn-sm btn-danger"
                >
                  Xoá
                </button>
                <Link
                  to={`/courses/${c.id}/sections`}
                  className="btn btn-sm btn-success me-2"
                >
                  Danh sách sections
                </Link>
              </td>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}
