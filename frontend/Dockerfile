# frontend/Dockerfile
FROM node:20-alpine

WORKDIR /app

# Instalar dependencias primero (aprovecha caché de Docker)
COPY package*.json ./
RUN npm install

COPY . .

EXPOSE 5173

# --host 0.0.0.0 es OBLIGATORIO para que Vite sea accesible
# desde fuera del contenedor (el host, el navegador, otros contenedores)
CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]