<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { getForm } from '@/services/api'
import type { Section } from '@/types/form'
import type { Answers } from '@/types/form'
import { submitForm } from '@/services/api'

const route = useRoute()
const router = useRouter()

const sections = ref<Section[]>([])
const answers = ref<Answers>({})

onMounted(async () => {
    try {
        const formId = route.params.id as string

        sections.value = await getForm(formId)

        sections.value.forEach(section => {
            section.payloads.forEach(payload => {
                if (payload.type === 'checkbox') {
                    answers.value[payload.id] = []
                }
            })
        })

        console.log(sections.value)
    } catch (err) {
        console.error(err)
    }
})


const handleSubmit = async () => {
    try {
        const formId = route.params.id as string

        await submitForm(formId, {
            answers: answers.value
        })


        answers.value = {}

        alert('Form berhasil dikirim')
        router.push('/success')
        
    } catch (err) {
        console.error(err)
        alert('Gagal mengirim form')
    }


}
</script>

<template>
    <div>
        <h1>Dynamic Form</h1>

        <div v-for="section in sections" :key="section.id" style="margin-bottom: 2rem">
            <h2>{{ section.name }}</h2>

            <div v-for="payload in section.payloads" :key="payload.id" style="margin-bottom: 1rem">
                <label>
                    <strong>{{ payload.label }}</strong>
                </label>

                <p v-if="payload.description">
                    {{ payload.description }}
                </p>

                <input v-if="payload.type === 'text'" type="text" v-model="answers[payload.id]" />

                <textarea v-else-if="payload.type === 'long_text'" rows="4" v-model="answers[payload.id]"></textarea>

                <div v-else-if="payload.type === 'radio_button'">
                    <label v-for="option in payload.options" :key="option.id">
                        <input type="radio" :name="payload.id" :value="option.id" v-model="answers[payload.id]" />
                        {{ option.label }}
                    </label>
                </div>

                <div v-else-if="payload.type === 'checkbox'">
                    <label v-for="option in payload.options" :key="option.id">
                        <input type="checkbox" :value="option.id" v-model="answers[payload.id]" />
                        {{ option.label }}
                    </label>
                </div>
            </div>
        </div>

        <hr />

        <button @click="console.log(answers)">
            Test Jawaban
        </button>

        <button @click="handleSubmit">
            Submit Form
        </button>

        <pre>{{ answers }}</pre>


    </div>
</template>
