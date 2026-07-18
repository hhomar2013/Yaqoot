   <div class=" mx-auto">
       <header class="flex justify-between items-center mb-10">
           <div class="flex items-center gap-4">
               {{-- <a href="#"
                   class="w-10 h-10 glass rounded-full flex items-center justify-center hover:bg-white/10 transition">
                   <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                       <path d="M13 19l-7-7 7-7"></path>
                   </svg>
               </a> --}}
               <h1 class="text-2xl font-bold italic">تكويد صنف جديد
                   {{-- <span class="text-[#d4af37] text-sm font-normal mr-2">New Item SKU</span> --}}
               </h1>
           </div>

       </header>

       <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

           <div class="lg:col-span-1 space-y-6">
               <div class="glass p-6 rounded-[2.5rem] text-center">
                   <div
                       class="upload-box group w-full h-[200px] rounded-[2.5rem] p-1 border-2 border-dashed border-[#d4af37]/30 group-hover:border-[#d4af37] transition-all duration-500 relative flex items-center justify-center bg-white/5 overflow-hidden shadow-2xl shadow-[#d4af37]/5">
                       @if ($form->image)
                           <img src="{{ $form->imagePreview }}" class="w-full h-full object-cover rounded-[2.2rem]">
                       @else
                           <div class="text-center">
                               <svg class="w-8 h-8 text-gray-500 mx-auto mb-1" fill="none" stroke="currentColor"
                                   viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                       d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                   </path>
                               </svg>
                               <span
                                   class="text-[10px] text-gray-500 uppercase tracking-tighter">{{ __('Image') }}</span>
                           </div>
                       @endif
                       <label
                           class="absolute inset-0 bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer">
                           <svg class="w-6 h-6 text-[#d4af37]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                               <path stroke-width="2"
                                   d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z">
                               </path>
                               <path stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                           </svg>
                           <input type="file" wire:model="form.image" class="hidden">
                       </label>

                   </div>
                   <div wire:loading wire:target="form.image"
                       class="absolute inset-0 flex items-center justify-center bg-black/50 rounded-[2.5rem]">
                       <div class="w-6 h-6 border-2 border-[#d4af37] border-t-transparent rounded-full animate-spin">
                       </div>
                   </div>
               </div>
               <div class="glass p-6 rounded-[2.5rem] text-center">
                   <h3 class="text-xs font-bold text-gray-500 mb-4">{{ __('Auto Qr Code') }}</h3>
                   @if ($form->sku)
                       <div class="bg-white p-2 rounded-xl inline-block">
                           <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data={{ $form->sku }}"
                               alt="QR Code">
                       </div>
                       <p class="mt-2 text-mono text-[10px]">{{ $form->sku }}</p>
                   @else
                       <p class="mt-2 text-mono text-[10px]">{{ __('Please enter a name to generate SKU') }}</p>
                   @endif
               </div>
               <div class="flex gap-3">
                   <x-button-add method="submit" text="{{ __('Save') }}" />
                   <button wire:click="cancel"
                       class="glass px-6 py-2 btn-delete  rounded-xl text-sm  transition">{{ __('Cancel') }}</button>

               </div>
           </div>

           <div class="lg:col-span-2 space-y-6">

               <div class="glass p-8 rounded-[2.5rem]">
                   <div class="flex items-center gap-3 mb-8">
                       <div class="w-1 h-6 gold-gradient rounded-full"></div>
                       <h3 class="text-lg font-bold">{{ __('Basic information') }}</h3>
                   </div>
                   <div class="grid grid-cols-2 gap-6">
                       <div class="w-full">
                           <label class="text-[10px] text-gray-500 mr-2 uppercase">{{ __('Arabic Name') }}</label>
                           <input type="text" wire:model="form.name_ar" class="w-full px-5 py-3.5 rounded-2xl">
                           @error('form.name_ar')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>

                       <div class="w-full">
                           <label class="text-[10px] text-gray-500 mr-2 uppercase">{{ __('English Name') }}</label>
                           <input type="text" wire:model.live.debounce.500ms="form.name_en"
                               class="w-full px-5 py-3.5 rounded-2xl">
                           @error('form.name_en')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>
                       <div class="w-full">
                           <label class="text-[10px] text-gray-500 mr-2 uppercase">{{ __('SKU') }}</label>
                           <input type="text" disabled wire:model.live="form.sku"
                               class="w-full px-5 py-3.5 rounded-2xl">
                           @error('form.sku')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>

                   </div>
                   <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                       <div class="space-y-2">
                           <label class="text-[10px] text-gray-500 mr-2">{{ __('Category') }}</label>
                           <select wire:model.live="form.category_id" class="w-full px-5 py-3.5 rounded-2xl">
                               <option value="">{{ __('Select Value from list') }}</option>
                               @foreach ($categories as $category)
                                   <option value="{{ $category->id }}">{{ $category->name }}</option>
                               @endforeach
                           </select>
                           @error('form.category_id')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>

                       @if ($form->categoryChild)
                           <div class="space-y-2">
                               <label class="text-[10px] text-gray-500 mr-2">{{ __('sub category') }}</label>
                               <select wire:model.live="form.categoryChild_id" class="w-full px-5 py-3.5 rounded-2xl">
                                   <option value="">{{ __('Select Value from list') }}</option>
                                   @foreach ($form->categoryChild as $child)
                                       <option value="{{ $child->id }}">{{ $child->name }}</option>
                                   @endforeach
                               </select>
                               @error('form.categoryChild_id')
                                   <p class="text-red-500 text-xs">{{ $message }}</p>
                               @enderror
                           </div>

                       @endif


                       <div class="space-y-2">
                           <label class="text-[10px] text-gray-500 mr-2">{{ __('Brands') }}</label>
                           <select wire:model.live="form.brand_id" class="w-full px-5 py-3.5 rounded-2xl">
                               <option value="">{{ __('Select Value from list') }}</option>
                               @foreach ($brands as $brand)
                                   <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                               @endforeach
                           </select>
                           @error('form.brand_id')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>

                   </div>
               </div>

               <div class="glass p-8 rounded-[2.5rem] transition-all {{ !$form->brand_id ? 'hidden' : '' }}">
                   <div class="flex items-center gap-3 mb-8">
                       <div class="w-1 h-6 gold-gradient rounded-full"></div>
                       <h3 class="text-lg font-bold">{{ __('Specifications and quantity') }}</h3>
                   </div>

                   <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                       <div class="space-y-2">
                           <label class="text-[10px] text-gray-500 mr-2">{{ __('Calibers') }}</label>
                           <select wire:model.live="form.caliber_id" class="w-full px-5 py-3.5 rounded-2xl">
                               <option value="">{{ __('Select Value from list') }}</option>
                               @foreach ($calibers as $caliber)
                                   <option value="{{ $caliber->id }}">{{ $caliber->name }}</option>
                               @endforeach
                           </select>
                           @error('form.caliber_id')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>
                       <div class="space-y-2">
                           <label
                               class="text-[10px] text-gray-500 mr-2">{{ __('Wight') . ' ( ' . __('Gram') . ' )' }}</label>
                           <input type="number" wire:model.live.debounce.500ms="form.weight" placeholder="0.000"
                               min="0" class="w-full px-5 py-3.5 rounded-2xl font-bold text-yellow-500">
                           @error('form.weight')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>

                       <div class="space-y-2">
                           <label
                               class="text-[10px] text-gray-500 mr-2">{{ __('Manufacturer') . '( ' . __('Gram') . ' )' }}</label>
                           <input type="number" wire:model="form.manufacturer" disabled placeholder="0.00"
                               class="w-full px-5 py-3.5 rounded-2xl">
                           @error('form.manufacturer')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                       </div>
                       <div class="space-y-2">
                           <label class="text-[10px] text-gray-500 mr-2">{{ __('Store quantity') }}</label>
                           <input type="number" wire:model.live="form.quantity" min="0"
                               class="w-full px-5 py-3.5 rounded-2xl" @disabled($form->is_Edit)>
                           @error('form.quantity')
                               <p class="text-red-500 text-xs">{{ $message }}</p>
                           @enderror
                           @if ($form->is_Edit)
                               <p class="text-red-500 text-xs">{{ __("Could'nt edit store quantity in edit mode") }}
                               </p>
                           @endif
                       </div>
                   </div>
               </div>

               <div class="glass p-8 rounded-[2.5rem]">
                   <div class="space-y-2">
                       <label class="text-[10px] text-gray-500 mr-2 uppercase">{{ __('Additional notes') }}</label>
                       <textarea rows="3" placeholder="{{ __('Any other technical details') }}" wire:model="form.notes"
                           class="w-full px-5 py-4 rounded-2xl"></textarea>
                   </div>
               </div>

           </div>
       </div>
       <br />
   </div>
