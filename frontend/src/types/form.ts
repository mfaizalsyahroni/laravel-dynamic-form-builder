// src/types/form.ts

export interface Option {
    id: string
    value: string
    parent_id: string
    label: string
}

export interface SupportingFile {
    value: string
    name: string
}

export interface Answer {
    name: string
    value: string | Option[]  // string untuk text/long_text, Option[] untuk radio/checkbox
}

export interface Payload {
    id: string
    label: string
    type: 'text' | 'long_text' | 'radio_button' | 'checkbox'
    sub_type?: 'date' | 'amount' | 'text'
    answer: Answer
    supporting_file: SupportingFile
    parent_id: string
    orm_only: 'yes' | 'no'
    description: string
    options: Option[]
    sub_payloads: Payload[]  // recursive, kalau ada nested
}

export interface Section {
    id: string
    name: string
    payloads: Payload[]
}

// untuk v-model answers di FormView
export type Answers = Record<string, string | string[]>
// string   → untuk text, long_text, radio_button (simpan id option yang dipilih)
// string[] → untuk checkbox (simpan array id option yang dicentang)