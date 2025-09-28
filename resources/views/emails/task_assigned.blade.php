@component('mail::message')
# New Task Assigned

**Title:** {{ $task->title }}

**Project:** {{ optional($task->project)->title ?? '—' }}

**Deadline:** {{ $task->deadline ? $task->deadline->format('Y-m-d H:i') : '—' }}

**Description:**
{{ $task->description }}



Thanks,<br>
{{ config('app.name') }}
@endcomponent
