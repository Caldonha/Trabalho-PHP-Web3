@extends('app.layouts.template')

@section('title', 'Editar Categoria')

@section('content')
<div class="row mt-5 pt-5">
    <div class="col">
    </div>
</div>
<div class="row mt-3 mb-5">
    <div class="col-12 col-md-8 col-lg-10 mx-auto">
        <div class="card p-4 shadow-sm">
            <h3 class="text-center mb-4">Editar Categoria</h3>
            <form action="{{ route('categories.update', $category) }}" method="POST" novalidate>
                @csrf
                @method('PUT')
                <div class="row g-4 mt-1">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Higiene" value="{{ old('title', $category->title) }}" maxlength="100" oninput="updateCounter('title','titleCount',100)">
                        <div class="form-text">Escolha um nome curto e claro.</div>
                        <div class="d-flex justify-content-between mt-1">
                           <small id="titleCount" class="text-muted">0/100</small>
                           @error('title')
                               <div class="invalid-feedback d-block">{{ $message }}</div>
                           @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="description" class="form-label">Descrição</label>
                        <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Ex: Itens relacionados à higiene pessoal" maxlength="255" oninput="updateCounter('description','descCount',255)">{{ old('description', $category->description) }}</textarea>
                        <div class="form-text">Descreva brevemente a categoria.</div>
                        <div class="d-flex justify-content-between mt-1">
                            <small id="descCount" class="text-muted">0/255</small>
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="color" class="form-label">Cor</label>
                        <div class="input-group">
                            <span class="input-group-text">#</span>
                            <input type="text" name="color" id="color" class="form-control @error('color') is-invalid @enderror" placeholder="RRGGBB" value="{{ old('color', $category->color ? '#'.ltrim($category->color, '#') : '') }}" maxlength="7" oninput="formatHexColor(this)">
                            <span class="input-group-text p-0 ps-2 pe-2">
                               @php($hex = old('color', $category->color ? '#'.ltrim($category->color, '#') : ''))
                               <span id="colorPreview" class="d-inline-block rounded-circle" style="width:16px;height:16px;background-color: {{ $hex ?: 'transparent' }}; border:1px solid #888;"></span>
                            </span>
                        </div>
                        <div class="form-text">Informe uma cor em formato hexadecimal. Ex: #4CAF50</div>
                        @error('color')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 d-flex align-items-center">
                        <input type="hidden" name="active" value="0">
                        <div class="form-check form-switch ms-2">
                            <input class="form-check-input" type="checkbox" role="switch" id="active" name="active" value="1" {{ old('active', $category->active ?? true) ? 'checked' : '' }}>
                            <label class="form-check-label" for="active">Ativo</label>
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                    <button type="submit" class="btn btn-success">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
<script>
function updateCounter(fieldId, counterId, max){
  const el = document.getElementById(fieldId);
  const countEl = document.getElementById(counterId);
  if(!el || !countEl) return;
  const len = el.value?.length || 0;
  countEl.textContent = `${len}/${max}`;
}

function formatHexColor(input){
  let v = input.value.trim();
  if(!v){ 
    const p = document.getElementById('colorPreview');
    if(p) p.style.backgroundColor = 'transparent';
    return;
  }
  if(!v.startsWith('#')) v = '#' + v;
  v = v.replace(/[^#A-Fa-f0-9]/g,'');
  if(v.length > 7) v = v.slice(0,7);
  input.value = v;
  const prev = document.getElementById('colorPreview');
  if(prev) prev.style.backgroundColor = v.length === 7 ? v : 'transparent';
}

// init counters
updateCounter('title','titleCount',100);
updateCounter('description','descCount',255);
// init color preview
(function(){
  const input = document.getElementById('color');
  const prev = document.getElementById('colorPreview');
  if(input && prev){
    const v = input.value;
    prev.style.backgroundColor = (v && v.length === 7) ? v : 'transparent';
  }
})();
</script>