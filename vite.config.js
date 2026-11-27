import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";

export default defineConfig({
  plugins: [
    laravel({
      input: [
        "resources/css/app.css",
        "resources/css/home.css",
        "resources/css/game-detail.css",
        "resources/css/wishlist.css",
        "resources/css/login.css",
        "resources/css/404.css",
        "resources/js/app.js",
      ],
      refresh: true,
    }),
    tailwindcss(),
  ],
});
