import { useForm, Controller } from "react-hook-form";
import { useEffect } from "react";
import { Button, TextInput, Textarea, Select, Stack } from "@mantine/core";
import { DateTimePicker } from "@mantine/dates";
import useApi from "@/hooks/useApi";

const SectionForm = ({
  courseId,
  section = null,
  onSectionCreated,
  onSectionUpdated,
  onSubmitted
}) => {
  const { register, handleSubmit, reset, setValue, control } = useForm();
  const sectionApi = useApi();

  useEffect(() => {
    if (section) {
      setValue("section_slug", section.section_slug);
      setValue("section_title", section.section_title);
      setValue("section_content", section.section_content || "");
      setValue("section_excerpt", section.section_excerpt || "");
      setValue("section_type", section.section_type);
      setValue("section_status", section.section_status);
      setValue("section_image", section.section_image || "");
      setValue("section_order", section.section_order || "");
      setValue("section_view_count", section.section_view_count || "");
      setValue("seo_keywords", section.seo_keywords || "");
      setValue("seo_description", section.seo_description || "");
      setValue("user_id", section.user_id || "");
      setValue("course_id", section.course_id || "");
      setValue("created_at", section.created_at || "");
      setValue("updated_at", section.updated_at || "");
    } else {
      reset();
    }
  }, [section, setValue, reset]);

  const onSubmit = async (data) => {
    try {
      const sectionData = {
        ...data,
        course_id: courseId,
        section_type: "section",
      };

      console.log(">>>>>>>>> data", data);
      console.log(">>>>>>>>> sectionData", sectionData);
      if (section) {
        // const response = await updateSection(section.id, sectionData);
        const response = await sectionApi.post(
          "api.edu.edu_course_sections.update",
          sectionData,
        );
        console.log(">>>>>> response trong onSubmit, ", response);
        onSectionUpdated(response?.result);
      } else {
        // const response = await createSection(sectionData);
        console.log(">>>>>>>>>>> created");
        const response = await sectionApi.post("api.edu.edu_course_sections.store", sectionData);
        console.log(">>>>>> response trong onSubmit, ", response);
        onSectionCreated(response?.result);
      }
      reset();
      onSubmitted?.();
    } catch (error) {
      console.error("Error submitting section:", error);
    }
  };

  return (
    <form onSubmit={handleSubmit(onSubmit)}>
      <Stack spacing="md">
        <TextInput
          label="Slug"
          placeholder="Nhập slug"
          {...register("section_slug", { required: true })}
          required
        />
        <TextInput
          label="Tiêu đề Section"
          placeholder="Nhập tiêu đề section"
          {...register("section_title", { required: true })}
          required
        />
        <Textarea
          label="Nội dung"
          placeholder="Nhập nội dung section"
          {...register("section_content")}
          minRows={4}
        />
        <Textarea
          label="Tóm tắt"
          placeholder="Nhập tóm tắt section"
          {...register("section_excerpt")}
          minRows={2}
        />
        <Select
          label="Loại section"
          {...register("section_type", { required: true })}
          data={[{ value: "section", label: "Phân đoạn" }]}
          defaultValue="section"
          required
        />
        <Select
          label="Trạng thái"
          {...register("section_status", { required: true })}
          data={[
            { value: "draft", label: "Bản nháp" },
            { value: "publish", label: "Xuất bản" },
            { value: "feature", label: "Nổi bật" },
            { value: "pending", label: "Đang chờ phê duyệt" },
            { value: "private", label: "Riêng tư" },
            { value: "trash", label: "Thùng rác" },
            { value: "auto-draft", label: "Bản nháp tự động" },
          ]}
          defaultValue="publish"
          required
        />
        <TextInput
          label="Ảnh minh họa (URL)"
          placeholder="Nhập URL ảnh minh họa"
          {...register("section_image")}
        />
        <TextInput
          label="Thứ tự"
          placeholder="Nhập thứ tự"
          {...register("section_order")}
        />
        <TextInput
          label="Lượt xem"
          placeholder="Nhập lượt xem"
          {...register("section_view_count")}
        />
        <Textarea
          label="Từ khóa SEO"
          placeholder="Nhập từ khóa SEO"
          {...register("seo_keywords")}
          minRows={2}
        />
        <Textarea
          label="Mô tả SEO"
          placeholder="Nhập mô tả SEO"
          {...register("seo_description")}
          minRows={2}
        />
        <TextInput
          label="User id"
          placeholder="Nhập user id"
          {...register("user_id")}
        />
        <TextInput
          label="Course id"
          placeholder="Nhập course id"
          {...register("course_id")}
        />
        <Controller
          control={control}
          name="created_at"
          render={({ field }) => (
            <DateTimePicker
              label="Ngày tạo"
              placeholder="Chọn ngày tạo"
              value={field.value}
              onChange={field.onChange}
            />
          )}
        />

        <Controller
          control={control}
          name="updated_at"
          render={({ field }) => (
            <DateTimePicker
              label="Ngày cập nhật"
              placeholder="Chọn ngày cập nhật"
              value={field.value}
              onChange={field.onChange}
            />
          )}
        />

        <Button type="submit" color="blue">
          {section ? "Cập nhật Section" : "Tạo Section"}
        </Button>
      </Stack>
    </form>
  );
};

export default SectionForm;
