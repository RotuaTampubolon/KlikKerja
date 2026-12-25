@php $exp = $experience ?? null; @endphp

<x-ui.input
    id="{{ $exp ? 'experience-title-'.$exp->id : 'experience-title-new' }}"
    name="title"
    type="text"
    label="Jabatan atau jenis pekerjaan"
    :value="$exp?->title"
    maxlength="100"
    placeholder="Jabatan / jenis pekerjaan *"
    required
/>
<x-ui.input
    id="{{ $exp ? 'experience-workplace-'.$exp->id : 'experience-workplace-new' }}"
    name="workplace"
    type="text"
    label="Tempat bekerja"
    :value="$exp?->workplace"
    maxlength="100"
    placeholder="Tempat bekerja"
/>
<div class="grid gap-3 sm:grid-cols-2">
    <x-ui.input
        id="{{ $exp ? 'experience-started-'.$exp->id : 'experience-started-new' }}"
        name="started_at"
        type="date"
        label="Tanggal mulai"
        :value="$exp?->started_at?->format('Y-m-d')"
    />
    <x-ui.input
        id="{{ $exp ? 'experience-ended-'.$exp->id : 'experience-ended-new' }}"
        name="ended_at"
        type="date"
        label="Tanggal selesai"
        :value="$exp?->ended_at?->format('Y-m-d')"
        title="Kosongkan jika masih bekerja"
    />
</div>
<x-ui.textarea
    id="{{ $exp ? 'experience-description-'.$exp->id : 'experience-description-new' }}"
    name="description"
    label="Deskripsi singkat"
    :value="$exp?->description"
    rows="3"
    maxlength="500"
    placeholder="Deskripsi singkat"
/>

