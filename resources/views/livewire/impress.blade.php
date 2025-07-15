<div>
    <div class="text-white m-10">
        {!! cache()->remember('impress_content', 60, fn() => file_get_contents(config('legal.impress'))) !!}
    </div>
</div>
