import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/css/student-dashboard.css",
                "resources/css/student-progress.css",
                "resources/css/student-courses.css",
                "resources/css/student-course-details.css",
                "resources/css/student-lessons.css",
                "resources/css/student-quizzes.css",
                "resources/css/student-assignments.css",
                "resources/css/teacher-dashboard.css",
                "resources/css/teacher-courses.css",
                "resources/js/app.js",
                "resources/js/student-lessons.js",
                "resources/js/teacher-lessons.js",
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ["**/storage/framework/views/**"],
        },
    },
});
