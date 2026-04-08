<div class="max-w-3xl mx-auto font-sans text-gray-200">

    <div class="flex items-center justify-between mb-8 sm:mb-12">
        <h1
            class="text-2xl font-black tracking-tight text-transparent sm:text-3xl bg-clip-text bg-gradient-to-r from-white to-gray-500 drop-shadow-md">
            Your Focus</h1>
        <button type="button" wire:click="$toggle('showHistory')"
            class="px-5 py-2.5 text-sm font-bold text-gray-300 transition-all border rounded-full shadow-lg bg-white/5 border-white/10 hover:bg-white/10 hover:text-white backdrop-blur-md hover:scale-105">
            {{ $showHistory ? '← Back to Focus' : 'View History' }}
        </button>
    </div>

    @if ($showHistory)
        <div class="p-6 border shadow-2xl sm:p-10 bg-black/40 backdrop-blur-2xl border-white/10 rounded-3xl">
            <h2 class="mb-8 text-xl font-bold text-white">History</h2>
            <div class="space-y-4">
                @forelse($this->history as $task)
                    <div
                        class="p-5 transition-all border shadow-sm rounded-2xl hover:bg-white/5 hover:scale-[1.01] duration-300 {{ $task->status === 'completed' ? 'bg-emerald-950/20 border-emerald-500/20 shadow-emerald-900/10' : 'bg-red-950/20 border-red-500/20 shadow-red-900/10' }}">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start sm:gap-0">
                            <div>
                                <p
                                    class="font-bold text-base sm:text-lg flex items-center gap-2 {{ $task->status === 'completed' ? 'text-emerald-400' : 'text-red-400' }}">
                                    @if ($task->status === 'completed')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M11.933 12.8a1 1 0 000-1.6L6.6 7.2A1 1 0 005 8v8a1 1 0 001.6.8l5.333-4zM19.933 12.8a1 1 0 000-1.6l-5.333-4A1 1 0 0013 8v8a1 1 0 001.6.8l5.333-4z">
                                            </path>
                                        </svg>
                                    @endif
                                    {{ $task->title }}
                                </p>
                                @if ($task->status === 'skipped')
                                    <p class="pl-3 mt-2 text-sm text-gray-400 border-l-2 border-red-500/30"><span
                                            class="font-bold text-gray-500">Reason:</span> {{ $task->skip_reason }}</p>
                                @endif
                            </div>
                            <span
                                class="px-3 py-1 text-xs font-bold tracking-widest text-gray-500 uppercase rounded-full shrink-0 bg-white/5">{{ $task->updated_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-12 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 mb-4 rounded-full bg-white/5">
                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <p class="font-medium text-gray-400">No tasks completed or skipped yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    @else
        @if ($currentTask)
            <div wire:key="task-{{ $currentTask->id }}" x-data="{
                isRunning: false,
                customMinutes: 25,
                timeLeft: 25 * 60,
                timer: null,
                init() {
                    this.$watch('customMinutes', value => {
                        if (!this.isRunning) {
                            this.timeLeft = (value || 0) * 60;
                        }
                    });
                },
                formatTime() {
                    let m = Math.floor(this.timeLeft / 60).toString().padStart(2, '0');
                    let s = (this.timeLeft % 60).toString().padStart(2, '0');
                    return m + ':' + s;
                },
                startFocus() {
                    if (this.isRunning || this.timeLeft <= 0) return;
                    this.isRunning = true;
                    this.$refs.lofiPlayer.src = 'https://www.youtube.com/embed/jfKfPfyJRdk?autoplay=1&controls=0';
                    this.timer = setInterval(() => {
                        if (this.timeLeft > 0) {
                            this.timeLeft--;
                        } else {
                            this.stopFocus();
                            alert('Sprint complete! Great focus.');
                        }
                    }, 1000);
                },
                stopFocus() {
                    this.isRunning = false;
                    clearInterval(this.timer);
                    if (this.$refs.lofiPlayer) { this.$refs.lofiPlayer.src = ''; }
                },
                resetTimer() {
                    this.stopFocus();
                    this.timeLeft = this.customMinutes * 60;
                }
            }"
                class="relative p-8 sm:p-12 overflow-hidden text-center border shadow-2xl bg-black/40 backdrop-blur-2xl border-white/10 rounded-[2rem]">

                <div
                    class="absolute top-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-indigo-500/20 blur-[100px] rounded-full pointer-events-none">
                </div>

                <iframe x-ref="lofiPlayer" class="hidden" allow="autoplay"></iframe>

                <div class="relative z-10">
                    <p
                        class="inline-flex items-center gap-2 px-4 py-1.5 mb-6 text-xs font-bold tracking-widest text-indigo-300 uppercase border rounded-full bg-indigo-500/10 border-indigo-500/20 sm:mb-8 sm:text-sm drop-shadow-md shadow-inner">
                        <span class="w-2 h-2 bg-indigo-400 rounded-full animate-pulse"></span>
                        Current Focus
                    </p>

                    <h1
                        class="mb-10 text-4xl font-extrabold leading-tight text-white sm:mb-12 sm:text-5xl drop-shadow-lg">
                        {{ $currentTask->title }}
                    </h1>

                    <div class="mb-12 sm:mb-16">
                        <div x-show="!isRunning" class="flex items-center justify-center gap-3 mb-6 transition-all">
                            <label class="text-sm font-bold tracking-wider text-gray-400 uppercase">Set Minutes</label>
                            <input type="number" x-model.number="customMinutes" min="1" max="120"
                                class="w-24 py-2 text-xl font-bold text-center text-white transition-all border shadow-inner rounded-xl bg-black/60 border-white/10 focus:ring-indigo-500 focus:border-indigo-500 focus:bg-black">
                        </div>

                        <div class="mb-8 font-mono text-7xl font-black tracking-tighter text-transparent sm:text-[8rem] bg-clip-text bg-gradient-to-b from-white via-white to-gray-500 drop-shadow-[0_0_40px_rgba(255,255,255,0.2)]"
                            x-text="formatTime()"></div>

                        <div class="flex flex-wrap justify-center gap-3 sm:gap-4">
                            <button type="button" x-show="!isRunning" @click="startFocus"
                                class="w-full px-8 py-4 text-base font-bold text-white transition-all border shadow-xl sm:w-auto rounded-2xl bg-indigo-600/80 border-indigo-400/30 hover:bg-indigo-500 hover:scale-105 shadow-indigo-900/30 backdrop-blur-md">
                                Start Sprint & Audio
                            </button>
                            <button type="button" x-show="isRunning" @click="stopFocus" style="display: none;"
                                class="w-full px-8 py-4 text-base font-bold transition-all border shadow-xl sm:w-auto rounded-2xl bg-amber-500/20 text-amber-300 border-amber-400/30 hover:bg-amber-500/40 backdrop-blur-md">
                                Pause
                            </button>
                            <button type="button" @click="resetTimer"
                                class="px-6 py-4 font-bold text-gray-300 transition-colors border rounded-2xl bg-white/5 border-white/10 hover:bg-white/10 backdrop-blur-md">
                                Reset Timer
                            </button>
                        </div>
                    </div>

                    <div
                        class="flex flex-col justify-center gap-3 pt-8 border-t sm:pt-10 border-white/10 sm:flex-row sm:gap-4">
                        <button type="button" @click="stopFocus(); $wire.completeTask()"
                            class="w-full sm:w-auto px-8 py-4 text-base font-bold text-white transition-all duration-200 border shadow-lg bg-emerald-600/80 border-emerald-500/50 backdrop-blur-md rounded-2xl hover:bg-emerald-500 hover:shadow-[0_0_40px_rgba(16,185,129,0.3)] hover:-translate-y-1">
                            Complete
                        </button>
                        <button type="button" wire:click="$set('showSkipModal', true)"
                            class="w-full px-8 py-4 text-base font-bold text-gray-300 transition-all duration-200 border sm:w-auto rounded-2xl bg-white/5 border-white/10 hover:border-red-500/50 hover:text-red-400 hover:bg-red-900/10">
                            Skip
                        </button>
                    </div>

                    @if ($showSkipModal)
                        <div x-data x-init="$nextTick(() => {
                            $el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            $refs.skipInput.focus();
                        })"
                            class="p-6 mt-8 text-left border shadow-2xl sm:p-8 bg-red-950/40 backdrop-blur-2xl rounded-3xl border-red-500/30 animate-fade-in-down">

                            <label class="block mb-3 text-sm font-bold tracking-wide text-red-300 uppercase">Why are you
                                skipping this?</label>

                            <input type="text" x-ref="skipInput" wire:model="skipReason"
                                placeholder="e.g., Waiting on an email reply..."
                                class="w-full p-4 mb-4 text-base text-white placeholder-gray-500 transition-all border shadow-inner bg-black/60 rounded-xl border-red-500/30 focus:ring-red-500 focus:border-red-500 focus:bg-black">

                            @error('skipReason')
                                <span class="block mb-4 text-xs font-bold text-red-400">{{ $message }}</span>
                            @enderror

                            <div class="flex flex-col gap-3 sm:flex-row">
                                <button type="button" @click="stopFocus(); $wire.skipTask()"
                                    class="w-full sm:w-auto px-6 py-3.5 text-sm font-bold text-white transition-colors border shadow-lg bg-red-600/80 border-red-500/50 rounded-xl hover:bg-red-500">Submit
                                    & Skip</button>
                                <button type="button" wire:click="$set('showSkipModal', false)"
                                    class="w-full sm:w-auto px-6 py-3.5 text-sm font-bold text-gray-300 transition-colors border bg-white/5 border-white/10 rounded-xl hover:bg-white/10 hover:text-white">Cancel</button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div
                class="p-10 text-center border shadow-2xl sm:p-16 bg-black/40 backdrop-blur-2xl border-white/10 rounded-[2rem]">
                <div class="relative flex items-center justify-center w-24 h-24 mx-auto mb-8 sm:w-32 sm:h-32">
                    <div class="absolute inset-0 border rounded-full bg-emerald-500/10 blur-xl"></div>
                    <div
                        class="relative flex items-center justify-center w-full h-full border rounded-full shadow-inner bg-emerald-950/40 border-emerald-500/30">
                        <svg class="w-12 h-12 text-emerald-400 drop-shadow-lg sm:w-16 sm:h-16" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <h2
                    class="mb-4 text-3xl font-black tracking-tight text-transparent sm:mb-4 sm:text-4xl bg-clip-text bg-gradient-to-r from-white to-gray-400 drop-shadow-md">
                    Queue is Empty</h2>
                <p class="mb-10 text-base font-medium text-gray-400 sm:mb-12 sm:text-lg">You've completely cleared your
                    focus queue. Ready for another sprint?</p>

                <form wire:submit="addTask" class="max-w-xl mx-auto">
                    <div class="relative flex flex-col gap-3 sm:flex-row sm:gap-2">
                        <div class="relative flex-1">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                            </div>
                            <input type="text" wire:model="newTaskTitle" placeholder="Type a new task..."
                                class="w-full py-4 pl-12 pr-4 text-base font-medium text-white placeholder-gray-500 transition-all border shadow-inner sm:text-lg bg-black/60 border-white/20 rounded-2xl focus:ring-indigo-500 focus:border-indigo-500 focus:bg-black focus:shadow-[0_0_30px_rgba(99,102,241,0.2)]">
                        </div>
                        <button type="submit"
                            class="w-full px-8 py-4 font-bold text-white transition-all border shadow-xl sm:w-auto bg-indigo-600/80 border-indigo-500/50 rounded-2xl hover:bg-indigo-500 shadow-indigo-900/40 hover:scale-105 shrink-0">
                            Add Task
                        </button>
                    </div>
                    @error('newTaskTitle')
                        <span
                            class="block mt-4 text-sm font-bold text-center text-red-400 sm:text-left drop-shadow-md">{{ $message }}</span>
                    @enderror
                </form>
            </div>
        @endif
    @endif
</div>
