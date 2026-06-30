<template>
    <div style="margin-bottom: 24px">
        <label style="display:block; font-weight:600; margin-bottom:4px">
            {{ field.label }}
        </label>
        <small style="display:block; color:#666; margin-bottom:8px">
            {{ field.description }}
        </small>

        <!-- radio_button -->
        <div v-if="field.type === 'radio_button'">
            <label v-for="opt in field.options" :key="opt.id" style="display:block; margin-bottom:4px">
                <input
                    type="radio"
                    :name="field.id"
                    :value="opt.id"
                    :checked="modelValue === opt.id"
                    @change="$emit('update:modelValue', opt.id)"
                />
                {{ opt.label }}
            </label>
        </div>

        <!-- checkbox -->
        <div v-else-if="field.type === 'checkbox'">
            <label v-for="opt in field.options" :key="opt.id" style="display:block; margin-bottom:4px">
                <input
                    type="checkbox"
                    :value="opt.id"
                    :checked="Array.isArray(modelValue) && modelValue.includes(opt.id)"
                    @change="handleCheckbox(opt.id, ($event.target as HTMLInputElement).checked)"
                />
                {{ opt.label }}
            </label>
        </div>

        <!-- long_text -->
        <textarea
            v-else-if="field.type === 'long_text'"
            :value="modelValue as string"
            @input="$emit('update:modelValue', ($event.target as HTMLTextAreaElement).value)"
            rows="4"
            style="width:100%; padding:8px; box-sizing:border-box"
        />

        <!-- text: date -->
        <input
            v-else-if="field.type === 'text' && field.sub_type === 'date'"
            type="date"
            :value="modelValue as string"
            @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
            style="padding:8px"
        />

        <!-- text: amount -->
        <input
            v-else-if="field.type === 'text' && field.sub_type === 'amount'"
            type="number"
            :value="modelValue as string"
            @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
            style="padding:8px"
        />

        <!-- text: default -->
        <input
            v-else
            type="text"
            :value="modelValue as string"
            @input="$emit('update:modelValue', ($event.target as HTMLInputElement).value)"
            style="padding:8px"
        />
    </div>
</template>

<script lang="ts">
import { defineComponent, type PropType } from 'vue'
import type { Payload } from '@/types/form'

export default defineComponent({
    name: 'FormField',
    props: {
        field: {
            type: Object as PropType<Payload>,
            required: true
        },
        modelValue: {
            type: [String, Array] as PropType<string | string[]>,
            default: ''
        }
    },
    emits: ['update:modelValue'],
    setup(props, { emit }) {
        const handleCheckbox = (optId: string, checked: boolean) => {
            const current = Array.isArray(props.modelValue) ? [...props.modelValue] : []
            if (checked) {
                emit('update:modelValue', [...current, optId])
            } else {
                emit('update:modelValue', current.filter(id => id !== optId))
            }
        }

        return { handleCheckbox }
    }
})
</script>