<div class="grid grid-cols-1 lg:grid-cols-[1fr_1.6fr] gap-6 items-stretch">
    <div class="flex flex-col gap-6">
        <div class="flex-1 min-h-0">
            {{ $getSlot() }}
        </div>
    </div>
    <div class="flex flex-col">
        {{ $getChildContainer()?->getComponents()[1] ?? '' }}
    </div>
</div>
