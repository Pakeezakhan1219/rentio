
@php
    $messages = [
        'success' => [
            'title' => 'Success',
            'class' => 'bg-[#e9f3e9] border-[#c9dfcb] text-[#28583d]',
        ],
        'error' => [
            'title' => 'Something went wrong',
            'class' => 'bg-red-50 border-red-200 text-red-800',
        ],
        'warning' => [
            'title' => 'Please note',
            'class' => 'bg-amber-50 border-amber-200 text-amber-800',
        ],
        'info' => [
            'title' => 'Information',
            'class' => 'bg-blue-50 border-blue-200 text-blue-800',
        ],
    ];
@endphp

<div class="space-y-3">

    @foreach($messages as $key => $message)

        @if(session()->has($key))
            <div class="border px-5 py-4 {{ $message['class'] }}"
                 role="alert">

                <div class="flex items-start justify-between gap-4">

                    <div>
                        <p class="font-bold text-sm">
                            {{ $message['title'] }}
                        </p>

                        <p class="text-sm mt-1">
                            {{ session($key) }}
                        </p>
                    </div>

                    <button type="button"
                            onclick="this.closest('[role=alert]').remove()"
                            aria-label="Dismiss message"
                            class="text-lg leading-none opacity-70 hover:opacity-100">
                        &times;
                    </button>

                </div>

            </div>
        @endif

    @endforeach

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4"
             role="alert">

            <p class="font-bold text-sm">Please check the following:</p>

            <ul class="list-disc pl-5 mt-2 text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

</div>
