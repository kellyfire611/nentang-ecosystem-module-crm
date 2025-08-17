import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { readdirSync, statSync } from "fs";
import { join, relative, dirname } from "path";
import { fileURLToPath } from "url";
import { glob } from "glob";
import react from "@vitejs/plugin-react";
import path from "path";

// ---------
/**
 * Get Files from a directory
 * @param {string} query
 * @returns array
 */
function GetFilesArray(query) {
  return glob.sync(query);
}

// Module JS Files
const moduleJsFiles = GetFilesArray("Resources/assets/js/**/*.js");

// Module Scss Files
const moduleScssFiles = GetFilesArray("Resources/assets/sass/**/!(_)*.scss");
const moduleCssFiles = GetFilesArray("Resources/assets/sass/**/*.css");

export default defineConfig({
  build: {
    outDir: "../../public/build-crm",
    emptyOutDir: true,
    manifest: "manifest.json",
  },
  resolve: {
    alias: {
      "@": path.resolve(__dirname, "Resources/assets/js/react"),
    },
  },
  plugins: [
    laravel({
      publicDirectory: "../../public",
      buildDirectory: "build-crm",
      input: [
        // React
        __dirname + "/Resources/assets/js/react/crm-backend.jsx",

        // Normal
        __dirname + "/Resources/assets/sass/app.scss",
        __dirname + "/Resources/assets/js/app.js",
        __dirname + "/Resources/assets/sass/app-print.scss",
        __dirname + "/Resources/assets/js/app-print.js",

        ...moduleJsFiles,
        ...moduleScssFiles,
        ...moduleCssFiles,
      ],
      refresh: true,
    }),
    react(),
  ],
});
// Scen all resources for assets file. Return array
//function getFilePaths(dir) {
//    const filePaths = [];
//
//    function walkDirectory(currentPath) {
//        const files = readdirSync(currentPath);
//        for (const file of files) {
//            const filePath = join(currentPath, file);
//            const stats = statSync(filePath);
//            if (stats.isFile() && !file.startsWith('.')) {
//                const relativePath = 'Modules/Test/'+relative(__dirname, filePath);
//                filePaths.push(relativePath);
//            } else if (stats.isDirectory()) {
//                walkDirectory(filePath);
//            }
//        }
//    }
//
//    walkDirectory(dir);
//    return filePaths;
//}

//const __filename = fileURLToPath(import.meta.url);
//const __dirname = dirname(__filename);

//const assetsDir = join(__dirname, 'Resources/assets');
//export const paths = getFilePaths(assetsDir);

//export const paths = [
//    'Modules/Test/Resources/assets/sass/app.scss',
//    'Modules/Test/Resources/assets/js/app.js',
//];
