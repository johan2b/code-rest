import { defineConfig } from "vite";
import { fileURLToPath } from "node:url";

const resolvePath = (path) => fileURLToPath(new URL(path, import.meta.url));

export default defineConfig({
    base: "./",
    server: {
        host: "localhost",
        port: 5173,
        strictPort: true,
        cors: true,
        origin: "http://localhost:5173",
    },
    build: {
        emptyOutDir: true,
        manifest: true,
        rollupOptions: {
            input: {
                inicio: resolvePath("./src/assets/js/inicio.js"),
                carta: resolvePath("./src/assets/js/carta.js"),
                "menu-del-dia": resolvePath("./src/assets/js/menu-del-dia.js"),
                historia: resolvePath("./src/assets/js/historia.js"),
                contacto: resolvePath("./src/assets/js/contacto.js"),
                legal: resolvePath("./src/assets/js/legal.js"),
                404: resolvePath("./src/assets/js/404.js"),
                showroom: resolvePath("./src/assets/js/showroom.js"),
                admin: resolvePath("./src/assets/js/admin.js"),
            },
            output: {
                entryFileNames: "assets/[name]-[hash].js",
                chunkFileNames: "assets/[name]-[hash].js",
                assetFileNames: "assets/[name]-[hash][extname]",
            },
        },
    },
});
