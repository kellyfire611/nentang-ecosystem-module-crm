// src/hooks/useApi.js
import { useState, useCallback } from "react";
import { notifications } from "@mantine/notifications";
import { apiGet, apiPost, apiPut, apiDelete } from "@/libs/apiClient";

const showSuccess = (message) =>
  notifications.show({
    title: "Thành công",
    message: message || "Thao tác thành công",
    color: "green",
  });

const showError = (message) =>
  notifications.show({
    title: "Lỗi",
    message: message || "Đã xảy ra lỗi",
    color: "red",
  });

const useApi = () => {
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);
  const [data, setData] = useState(null);

  const callApi = useCallback(async (apiCall, options = {}) => {
    const {
      showSuccessMessage,
      showErrorMessage,
      onSuccess,
      onError,
      setState = true, // false nếu muốn tự xử lý state ngoài component
    } = options;

    setState && setLoading(true);
    setState && setError(null);

    try {
      const response = await apiCall;
      console.log(">>>>>>>> response", response);

      if (setState) setData(response.data?.result);
      if (showSuccessMessage) {
        showSuccess(showSuccessMessage === true ? null : showSuccessMessage);
      }
      if (onSuccess) onSuccess(response.data);

      return response.data;
    } catch (err) {
      const message = err.response?.data?.message || err.message;

      if (showErrorMessage !== false) {
        showError(
          showErrorMessage === true || showErrorMessage === undefined
            ? message
            : showErrorMessage,
        );
      }
      if (setState) setError(err);
      if (onError) onError(err);

      throw err;
    } finally {
      setState && setLoading(false);
    }
  }, []);

  const append = (item) => {
    setData((prev) => [...(prev || []), item]);
  };

  const update = (id, newData) => {
    setData((prev) =>
      prev.map((d) => (d.id === id ? { ...d, ...newData } : d)),
    );
  };

  const remove = (id) => {
    setData((prev) => prev.filter((d) => d.id !== id));
  };

  return {
    loading,
    error,
    data,
    setData,
    append,
    update,
    remove,
    get: (url, params, options) => callApi(apiGet(url, params), options),
    post: (url, data, options) => callApi(apiPost(url, data), options),
    put: (url, data, options) => callApi(apiPut(url, data), options),
    delete: (url, options) => callApi(apiDelete(url), options),
  };
};

export default useApi;
