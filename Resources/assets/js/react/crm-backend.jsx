import React from "react";
import ReactDOM from "react-dom/client";
import BackendApp from "@/backend/BackendApp";
import "react-toastify/dist/ReactToastify.css";
import {
  MantineProvider,
  Container,
  Title,
  Button,
  Group,
} from "@mantine/core";
import { Notifications } from "@mantine/notifications";
import { ModalsProvider } from "@mantine/modals";
import "@mantine/core/styles.css";
import "@mantine/notifications/styles.css";
import '@mantine/dates/styles.css';

ReactDOM.createRoot(document.getElementById("admin-root")).render(
  <React.StrictMode>
    <MantineProvider
      withGlobalStyles
      withNormalizeCSS
      theme={{
        primaryColor: "blue",
        colorScheme: "light",
        fontFamily: "Inter, sans-serif",
      }}
    >
      <Notifications position="top-right" />
      <ModalsProvider>
        <BackendApp />
      </ModalsProvider>
    </MantineProvider>
  </React.StrictMode>,
);
