<a href="{{$sponsor->url}}"
   target="_blank"
   rel="noopener noreferrer"
   class="block">
    <div class="bg-white p-8 rounded-xl shadow-sm border-2 border-{{$color}}-200 text-center hover:shadow-lg transition-shadow hover:border-{{$color}}-400 cursor-pointer relative">
        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-{{$color}}-500 text-white px-3 py-1 rounded-full text-xs font-semibold shadow-lg">
                                {{strtoupper($sponsor->tier)}}
                            </span>
        </div>

        <div class="w-24 h-24 bg-blue-50 rounded-lg flex items-center justify-center mx-auto mb-6 p-4">
            <img src="{{$sponsor->logo()}}"
                 alt="{{$sponsor->name}} Logo"
                 class="w-full h-full object-contain">
        </div>
        <h3 class="text-xl font-semibold text-gray-900 mb-4">{{$sponsor->name}}</h3>
        <p class="text-gray-600">
            {{$sponsor->description}}
        </p>
    </div>
</a>
