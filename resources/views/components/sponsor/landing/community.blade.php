<a href="{{$sponsor->url}}" target="_blank" rel="noopener noreferrer" class="group">
    <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-200 p-4 border-2 border-blue-200 hover:border-blue-400">
        <div class="w-16 h-16 mx-auto flex items-center justify-center">
            <img
                src="{{ $sponsor->logo() }}"
                alt="{{$sponsor->name}}" class="max-w-full max-h-full object-contain">
        </div>
    </div>
</a>
