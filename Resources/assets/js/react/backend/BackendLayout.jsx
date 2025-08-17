import React from "react";
import { Link, Outlet, useLocation } from "react-router-dom";
import "@/backend/Backend.css";

export default function BackendLayout() {
  const location = useLocation();

  const isActive = (path) => location.pathname.includes(path);

  return (
    <div className="react-container">
      <div>
        <Link
          to="/courses"
          className={`nav-link ${isActive("/courses") ? "active fw-bold" : ""}`}
        >
          🧑‍🏫 Khóa học
        </Link>
        <Link
          to="/lessons"
          className={`nav-link ${isActive("/lessons") ? "active fw-bold" : ""}`}
        >
          🧑‍🏫 Bài học
        </Link>
      </div>
      <Outlet />
    </div>
  );
}
