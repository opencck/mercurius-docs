# spec: BRIEF §6.3 — сборка на сервере; страницы пререндерятся, Node-сервер отдаёт их и /mcp
FROM node:24-bookworm-slim AS build
# Нативные модули (better-sqlite3, sharp): если готовой сборки нет — компиляция
RUN apt-get update && apt-get install -y --no-install-recommends python3 make g++ && rm -rf /var/lib/apt/lists/*
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY . .
RUN npm run build

FROM node:24-bookworm-slim
ENV NODE_ENV=production HOST=0.0.0.0 PORT=3000
WORKDIR /app
COPY --from=build --chown=node:node /app/.output ./.output
# Nuxt Content держит базу SQLite в .data — каталог должен быть доступен на запись
RUN mkdir -p .data && chown node:node /app /app/.data
USER node
EXPOSE 3000
HEALTHCHECK --interval=30s --timeout=5s --start-period=20s \
  CMD node -e "fetch('http://127.0.0.1:3000/en').then(r=>process.exit(r.ok?0:1)).catch(()=>process.exit(1))"
CMD ["node", ".output/server/index.mjs"]
