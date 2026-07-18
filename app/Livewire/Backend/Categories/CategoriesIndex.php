<?php
namespace App\Livewire\Backend\Categories;

use App\Core\Services\backend\cateogryService;
use App\Helpers\WithPreviewHelper;
use App\Livewire\Forms\backend\categoriesForm;
use App\Models\Categories;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

class CategoriesIndex extends Component
{
    use WithFileUploads, WithPreviewHelper;

    #[Layout('backend.layouts.cp')]
    protected $listeners = ['categoriesIndexUpdated' => '$refresh', 'editParent' => 'editParent', 'deleteParent' => 'deleteParent'];
    public categoriesForm $form;

    public $selectedParent = null;

    public $categoryType = 'parent';
    public $selectedParentName;

    public $search = '';

    public $showModal = false;
    public $is_active = false;

    public $is_edit_parent = false;
    public $showSubModal = false;
    public $sub_is_active = false;

    public $sub_is_edit = false;

    public $edit_parent_id;


    protected function rules()
    {
        return [
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
            'image' => ($this->form->image && !is_string($this->form->image))
                ? 'nullable|max:5000|mimes:jpeg,png,jpg,gif,svg,webp'
                : 'nullable',
        ];
    }// rules categories form

    private function getParent($parentId)
    {
        $parent = Categories::query()->findOrFail($parentId);
        $this->form->parent_id = $parent->id;
        $this->selectedParent = $parent->id;
        $this->selectedParentName = $parent->name;
    }

    public function openModal($type = 'parent', $id = null)
    {
        $this->categoryType = $type;
        $this->form->resetValidation();
        if ($type == 'chiled') {
            $this->getParent($id);
        }
        $this->showModal = true;
    } // openModal


    public function closeModal()
    {
        $this->reset();
        $this->resetValidation();
        $this->showModal = false;
    } //close modal

    public function toggleActive()
    {
        $this->is_active = !$this->is_active;
    }


    public function categoryMethods(cateogryService $cateogryService)
    {
        $this->is_edit_parent ? $this->updateCategory($cateogryService) : $this->saveCategory($cateogryService);
        $this->reset();
        $this->showModal = false;
    }

    public function saveCategory(cateogryService $cateogryService)
    {
        $rules = $this->rules();
        $this->form->validate($rules);
        $categoryDto = $this->form->toDTO();
        $cateogryService->createCategory($categoryDto);
        $this->dispatch('success', message: __('Done saved successfully'));
        $this->reset();
        $this->showModal = false;
    } //save category

    public function updateCategory(cateogryService $cateogryService)
    {
        $rules = $this->rules();
        $this->form->validate($rules);
        $categoryDto = $this->form->toDTO();
        $category = Categories::findOrFail($this->edit_parent_id);
        $cateogryService->updateCategory($category, $categoryDto);
        $this->dispatch('success', message: __('Done Updated successfully'));
        $this->reset();
        $this->showModal = false;
    } //update category


    public function selectParent($parentId)
    {
        $this->selectedParent = $parentId;
    } //select parent


    public function editParent($parentId, $type = 'parent')
    {
        $parent = Categories::findOrFail($parentId);
        $this->form->name_ar = $parent->getTranslation('name', 'ar');
        $this->form->name_en = $parent->getTranslation('name', 'en');
        $this->form->image = $parent->image;
        $this->form->imagePreview = $this->form->image ? asset('storage/' . $this->form->image) : null;
        $this->form->old_image_path = $parent->image;
        $this->is_active = $parent->is_active;
        $this->is_edit_parent = true;
        $this->edit_parent_id = $parentId;
        $this->selectedParent = $parent->parent_id;
        $this->openModal($type, $parent->parent_id);
    } //edit category



    public function deleteParent(cateogryService $cateogryService, $id)
    {
        $cateogryService->deleteCategory($id);
        $this->dispatch('success', message: __('Done Deleted successfully'));
    } //delete category




    public function render()
    {
        $parents = Categories::main()->with('children')->get();
        $subCategories = Categories::sub()
            ->when($this->selectedParent, function ($query) {
                $query->where('parent_id', $this->selectedParent);
            })
            ->when($this->search, function ($query) {
                $query->ofName($this->search);
            })
            ->get();

        return view('livewire.backend.categories.categories-index', [
            'parents' => $parents,
            'subCategories' => $subCategories,
        ]);
    }
}
