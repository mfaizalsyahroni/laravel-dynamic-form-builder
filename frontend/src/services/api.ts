import axios from 'axios'
import type { Section, Answers } from '@/types/form'

const http = axios.create({
    baseURL: import.meta.env.VITE_API_URL ?? 'http://127.0.0.1:8000/api',
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    }
})

// GET /api/forms/{id}
export const getForm = async (id: string): Promise<Section[]> => {
    const { data } = await http.get(`/forms/${id}`)
    return data
}

// POST /api/forms/{id}/submit
export const submitForm = async (
    id: string,
    payload: { answers: Answers }
): Promise<void> => {
    await http.post(`/forms/${id}/submit`, payload)
}