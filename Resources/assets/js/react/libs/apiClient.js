// src/lib/apiClient.js
import axios from "axios";
// import { getAccessToken, refreshToken } from "./authHelper";
import { route } from "ziggy-js";
import { Ziggy } from "@/ziggy.js";

let accessToken = null;

const api = axios.create({
  baseURL: Ziggy.url,
  timeout: 10000,
});

// Lấy token một lần và cache
async function fetchAccessToken() {
  if (accessToken) return accessToken;

  try {
    const response = await axios.get(
      route("api.core.auth.getToken", undefined, false, Ziggy),
      {
        withCredentials: true, // dùng session từ trình duyệt
      },
    );
    accessToken = response.data.token;
    return accessToken;
  } catch (error) {
    console.error("Lỗi lấy JWT:", error);
    return null;
  }
}

// Thêm token trước mỗi request
api.interceptors.request.use(async (config) => {
  const token = await fetchAccessToken();
  console.log(">>>>>>>>> token in interceptors", token);
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  config.headers.Accept = "application/json";
  config.headers["X-Nentang-Version"] = "1.0";
  return config;
});

// Tự động refresh token nếu 401
// api.interceptors.response.use(
//   (response) => response,
//   async (error) => {
//     const originalRequest = error.config;
//     if (error.response?.status === 401 && !originalRequest._retry) {
//       originalRequest._retry = true;
//       try {
//         await refreshToken();
//         const token = getAccessToken();
//         axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
//         return api(originalRequest);
//       } catch (refreshError) {
//         window.location.href = "/login";
//       }
//     }
//     return Promise.reject(error);
//   },
// );

// Các hàm gọi API thô
export const apiGet = (url, params) =>
  api.get(route(url, params, false, Ziggy));

export const apiPost = (url, data = {}) =>
  api.post(route(url, undefined, false, Ziggy), data);

export const apiPut = (url, data = {}) =>
  api.put(route(url, undefined, false, Ziggy), data);

export const apiDelete = (url) =>
  api.delete(route(url, undefined, false, Ziggy));
