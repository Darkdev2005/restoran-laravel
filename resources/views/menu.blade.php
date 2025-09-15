<x-layouts.main>
    <x-page-header>
        Menu
    </x-page-header>

    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center">
                <h5 class="section-title text-primary">Food Menu</h5>
                <h1 class="mb-5">Most Popular Items</h1>
            </div>

            <div class="tab-content">
                <div id="tab-1" class="tab-pane fade show p-0 active">
                    <div class="row g-4">
                        @foreach ($menuItems->where('category', 'Breakfast') as $item)
                            <div class="col-lg-6">
                                <div class="d-flex align-items-center">
                                    <img class="flex-shrink-0 img-fluid rounded" src="{{ $item->image_url }}" alt="" style="width: 80px;">
                                    <div class="w-100 d-flex flex-column text-start ps-4">
                                        <h5 class="d-flex justify-content-between border-bottom pb-2">
                                            <span>{{ $item->name }}</span>
                                            <span class="text-primary">${{ $item->price }}</span>
                                        </h5>
                                        <small class="fst-italic">{{ $item->description }}</small>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.main>
