  <div class="fixed inset-0 z-[100] flex items-center justify-center p-4 overflow-y-auto">
      <div class="absolute inset-0 bg-black/90 backdrop-blur-xl" wire:click="closeModal"></div>
      <div
          class="glass w-full max-w-lg rounded-[3rem] border border-white/10 relative z-10 shadow-2xl animate-in zoom-in duration-300 overflow-hidden">
          <form wire:submit.prevent="categoryMethods" class="p-8" wire:loading.attr="disabled">
              <div class="text-center mb-8">
                  <h3 class="text-2xl font-bold mb-2">
                      {{ $is_edit_parent ? __('Edit') : __('New') }} </h3>
                  @if ($categoryType == 'chiled')
                      <span class="text-sm text-gray-600">{{ __('Category') }} :
                          {{ $selectedParentName }}</span>
                  @endif
                  <div class="h-1 w-12 gold-gradient mx-auto rounded-full"></div>
              </div>
              <div class="flex justify-center mb-10">
                  <div class="relative group">
                      <div
                          class="w-32 h-32 rounded-[2.5rem] p-1 border-2 border-dashed border-[#d4af37]/30 group-hover:border-[#d4af37] transition-all duration-500 relative flex items-center justify-center bg-white/5 overflow-hidden shadow-2xl shadow-[#d4af37]/5">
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
                              <svg class="w-6 h-6 text-[#d4af37]" fill="none" stroke="currentColor"
                                  viewBox="0 0 24 24">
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
              </div>

              <div class="text-center">
                  @error('form.image')
                      <p class="text-red-500 text-[10px] mt-2 mr-2">{{ $message }}</p>
                  @enderror
              </div>
              <br>
              <div class="space-y-6">
                  <div class="relative">
                      <input wire:model.live="form.name_ar" type="text" placeholder="{{ __('Arabic Name') }}"
                          class="glass w-full rounded-2xl px-6 py-4 border-white/5 focus:border-[#d4af37]/50 focus:ring-1 focus:ring-[#d4af37]/50 outline-none transition-all placeholder:text-gray-600">
                      @error('form.name_ar')
                          <p class="text-red-500 text-[10px] mt-2 mr-2">{{ $message }}</p>
                      @enderror
                  </div>
                  <div class="relative">
                      <input wire:model.live="form.name_en" type="text" placeholder="{{ __('English Name') }}"
                          dir="ltr"
                          class="glass w-full rounded-2xl px-6 py-4 border-white/5 focus:border-[#d4af37]/50 focus:ring-1 focus:ring-[#d4af37]/50 outline-none transition-all placeholder:text-gray-600">
                      @error('form.name_en')
                          <p class="text-red-500 text-[10px] mt-2 ml-2">{{ $message }}</p>
                      @enderror
                  </div>
              </div>
              <div class="flex gap-4 mt-12">
                  <button type="submit"
                      class="flex-[2] gold-gradient py-4 rounded-2xl text-sm font-bold t-light shadow_btn active:scale-95 transition-all cursor-pointer">{{ __('Save') }}</button>
                  <button type="button" wire:click="closeModal"
                      class="flex-1 py-4 rounded-2xl text-sm font-bold t-danger cursor-pointer">{{ __('Cancel') }}</button>
              </div>
          </form>
      </div>
  </div>
