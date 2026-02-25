# React integration examples

## API client (`src/api/client.ts`)

```ts
import axios from 'axios';

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL ?? 'http://localhost:8000/api',
});
```

## News service (`src/api/news.ts`)

```ts
import { api } from './client';

export const getNews = (params?: Record<string, string | number>) => api.get('/news', { params });
export const getNewsById = (id: number) => api.get(`/news/${id}`);
export const createNews = (payload: unknown) => api.post('/news', payload);
export const updateNews = (id: number, payload: unknown) => api.put(`/news/${id}`, payload);
export const deleteNews = (id: number) => api.delete(`/news/${id}`);
```

## Example list component (`src/pages/NewsList.tsx`)

```tsx
import { useEffect, useState } from 'react';
import { getNews } from '../api/news';

export default function NewsList() {
  const [items, setItems] = useState<any[]>([]);

  useEffect(() => {
    getNews({ department_id: 1 }).then((res) => setItems(res.data.data));
  }, []);

  return (
    <ul>
      {items.map((item) => (
        <li key={item.id}>{item.title}</li>
      ))}
    </ul>
  );
}
```
