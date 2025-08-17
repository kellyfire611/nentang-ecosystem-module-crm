import { useForm } from "react-hook-form";
import { useEffect } from "react";
import {
  createLesson,
  createLessonSection,
  updateLesson,
} from "@/api/lessonApi";

const LessonForm = ({
  courseId,
  sectionId,
  lesson = null,
  onLessonCreated,
  onLessonUpdated,
}) => {
  const { register, handleSubmit, reset, setValue } = useForm();

  // Nếu có lesson (chế độ chỉnh sửa), điền dữ liệu vào form
  useEffect(() => {
    if (lesson) {
      setValue("lesson_title", lesson.lesson_title);
      setValue("lesson_slug", lesson.lesson_slug);
      setValue("lesson_content", lesson.lesson_content || "");
      setValue("lesson_excerpt", lesson.lesson_excerpt || "");
      setValue(
        "lesson_result_after_learn",
        lesson.lesson_result_after_learn || "",
      );
      setValue(
        "lesson_prerequisite_note",
        lesson.lesson_prerequisite_note || "",
      );
      setValue(
        "lesson_recheck_knowledge",
        lesson.lesson_recheck_knowledge || "",
      );
      setValue("lesson_status", lesson.lesson_status);
      setValue("lesson_image", lesson.lesson_image || "");
      setValue("lesson_password", lesson.lesson_password || "");
      setValue("lesson_total_minutes", lesson.lesson_total_minutes || "");
      setValue("lesson_is_previewable", lesson.lesson_is_previewable || false);
      setValue("seo_keywords", lesson.seo_keywords || "");
      setValue("seo_description", lesson.seo_description || "");
    } else {
      reset();
    }
  }, [lesson, setValue, reset]);

  const onSubmit = async (data) => {
    try {
      const lessonData = {
        ...data,
        course_id: courseId,
        lesson_type: "lp_lesson", // Giá trị mặc định từ schema
      };

      if (lesson) {
        // Chế độ chỉnh sửa
        const response = await updateLesson(lesson.id, lessonData);
        onLessonUpdated(response);
      } else {
        // Chế độ tạo mới
        const response = await createLesson(lessonData);
        // Tạo liên kết với section
        await createLessonSection({
          section_id: sectionId,
          lesson_id: response.data.id,
          course_id: courseId,
        });
        onLessonCreated(response);
      }
      reset(); // Reset form sau khi submit
    } catch (error) {
      console.error("Error submitting lesson:", error);
    }
  };

  return (
    <form
      onSubmit={handleSubmit(onSubmit)}
      style={{
        margin: "20px 0",
        padding: "20px",
        border: "1px solid #ddd",
        borderRadius: "8px",
      }}
    >
      <h3>{lesson ? "Chỉnh sửa Bài học" : "Thêm Bài học mới"}</h3>

      <div style={{ marginBottom: "10px" }}>
        <label>Tiêu đề Bài học</label>
        <input
          {...register("lesson_title", { required: true })}
          placeholder="Nhập tiêu đề bài học"
          style={{ width: "100%", padding: "8px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Slug</label>
        <input
          {...register("lesson_slug", { required: true })}
          placeholder="Nhập slug"
          style={{ width: "100%", padding: "8px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Nội dung</label>
        <textarea
          {...register("lesson_content")}
          placeholder="Nhập nội dung bài học"
          style={{ width: "100%", padding: "8px", minHeight: "100px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Tóm tắt</label>
        <textarea
          {...register("lesson_excerpt")}
          placeholder="Nhập tóm tắt bài học"
          style={{ width: "100%", padding: "8px", minHeight: "60px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>K Mickết quả sau khi học</label>
        <textarea
          {...register("lesson_result_after_learn")}
          placeholder="Nhập kết quả sau khi học"
          style={{ width: "100%", padding: "8px", minHeight: "60px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Yêu cầu đầu vào</label>
        <textarea
          {...register("lesson_prerequisite_note")}
          placeholder="Nhập yêu cầu đầu vào"
          style={{ width: "100%", padding: "8px", minHeight: "60px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Kiểm tra kiến thức</label>
        <textarea
          {...register("lesson_recheck_knowledge")}
          placeholder="Nhập nội dung kiểm tra"
          style={{ width: "100%", padding: "8px", minHeight: "60px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Trạng thái</label>
        <select
          {...register("lesson_status", { required: true })}
          style={{ width: "100%", padding: "8px" }}
        >
          <option value="draft">Bản nháp</option>
          <option value="publish">Xuất bản</option>
          <option value="feature">Nổi bật</option>
          <option value="pending">Đang chờ phê duyệt</option>
          <option value="private">Riêng tư</option>
          <option value="trash">Thùng rác</option>
          <option value="auto-draft">Bản nháp tự động</option>
        </select>
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Ảnh minh họa (URL)</label>
        <input
          {...register("lesson_image")}
          placeholder="Nhập URL ảnh minh họa"
          style={{ width: "100%", padding: "8px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Mật khẩu (nếu có)</label>
        <input
          {...register("lesson_password")}
          type="password"
          placeholder="Nhập mật khẩu"
          style={{ width: "100%", padding: "8px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Thời lượng (phút)</label>
        <input
          {...register("lesson_total_minutes")}
          type="number"
          placeholder="Nhập số phút"
          style={{ width: "100%", padding: "8px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Có thể xem trước?</label>
        <input {...register("lesson_is_previewable")} type="checkbox" />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Từ khóa SEO</label>
        <textarea
          {...register("seo_keywords")}
          placeholder="Nhập từ khóa SEO"
          style={{ width: "100%", padding: "8px", minHeight: "60px" }}
        />
      </div>

      <div style={{ marginBottom: "10px" }}>
        <label>Mô tả SEO</label>
        <textarea
          {...register("seo_description")}
          placeholder="Nhập mô tả SEO"
          style={{ width: "100%", padding: "8px", minHeight: "60px" }}
        />
      </div>

      <button
        type="submit"
        style={{
          padding: "10px 20px",
          background: "#007bff",
          color: "#fff",
          border: "none",
          borderRadius: "4px",
        }}
      >
        {lesson ? "Cập nhật Bài học" : "Tạo Bài học"}
      </button>
    </form>
  );
};

export default LessonForm;
