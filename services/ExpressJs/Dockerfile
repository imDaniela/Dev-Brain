# ExpressJs/Dockerfile
FROM node:20-alpine

WORKDIR /app

COPY package*.json ./
RUN npm install

COPY . .

EXPOSE 3001

# nodemon para hot-reload en desarrollo
CMD ["npx", "nodemon", "--watch", "src", "src/index.js"]