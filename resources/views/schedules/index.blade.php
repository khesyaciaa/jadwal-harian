@extends('layouts.app')

@section('content')
<main x-data="{}" class="mx-auto min-h-screen max-w-[1600px] px-4 pb-28 pt-5 sm:px-6 lg:px-10 lg:py-8">
    <div id="schedule-content" class="mx-auto max-w-[1440px]">
        @include('components.navbar')

        @if (session('status'))
            <div class="mb-5 rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        <div class="mb-5 flex gap-2 rounded-2xl bg-white p-1.5 shadow-sm ring-1 ring-slate-200/70 md:hidden" role="tablist" aria-label="Tampilan jadwal" x-data="{ mobileTab: localStorage.getItem('daylight-mobile-tab') || 'timeline' }" @mobile-tab.window="mobileTab = $event.detail; localStorage.setItem('daylight-mobile-tab', mobileTab)">
            <button type="button" role="tab" :aria-selected="mobileTab === 'calendar'" class="flex-1 rounded-xl px-3 py-2.5 text-sm font-semibold transition" :class="mobileTab === 'calendar' ? 'bg-slate-900 text-white' : 'text-slate-500'" @click="$dispatch('mobile-tab', 'calendar')">Agenda</button>
            <button type="button" role="tab" :aria-selected="mobileTab === 'timeline'" class="flex-1 rounded-xl px-3 py-2.5 text-sm font-semibold transition" :class="mobileTab === 'timeline' ? 'bg-slate-900 text-white' : 'text-slate-500'" @click="$dispatch('mobile-tab', 'timeline')">Timeline</button>
        </div>

        <div class="grid items-start gap-6 lg:grid-cols-[310px_minmax(0,1fr)] xl:gap-8" x-data="{ mobileTab: localStorage.getItem('daylight-mobile-tab') || 'timeline' }" @mobile-tab.window="mobileTab = $event.detail; localStorage.setItem('daylight-mobile-tab', mobileTab)">
            <aside class="space-y-5" :class="mobileTab === 'calendar' ? '' : 'hidden lg:block'">
                @include('components.sidebar-calendar')
                @include('components.agenda-list')
            </aside>
            <section class="min-w-0" :class="mobileTab === 'timeline' ? '' : 'hidden lg:block'">
                @include('components.timeline-week')
            </section>
        </div>
    </div>

    @include('components.bottom-nav')
    @include('components.schedule-modal')
</main>
@endsection
