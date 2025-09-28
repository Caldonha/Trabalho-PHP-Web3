<div class="row pt-3">
    <div class="col-12 col-lg-8 mx-auto">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">Cadastrar Categoria</li>
            </ol>
        </nav>
        <div class="card shadow-sm">
            <div class="card-header text-center position-relative">
                <h5 class="mb-0">Cadastrar Categoria</h5>
                <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-primary position-absolute end-0 top-50 translate-middle-y">
                    Visualizar Categorias
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('categories.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="row g-4 mt-1">
                        <div class="col-md-6">
                            <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" placeholder="Ex: Higiene" value="{{ old('title') }}" maxlength="100" oninput="updateCounter('title', 'titleCount', 100)">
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
                            <textarea name="description" id="description" rows="3" class="form-control @error('description') is-invalid @enderror" placeholder="Ex: Itens relacionados à higiene pessoal" maxlength="255" oninput="updateCounter('description', 'descCount', 255)">{{ old('description') }}</textarea>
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
                                <input type="text" name="color" id="color" class="form-control @error('color') is-invalid @enderror" placeholder="RRGGBB" value="{{ old('color') }}" maxlength="7" oninput="formatHexColor(this)">
                            </div>
                            <div class="form-text">Informe uma cor em formato hexadecimal. Ex: #4CAF50</div>
                            @error('color')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 d-flex align-items-center">
                            <div class="form-check form-switch ms-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="active" name="active" value="1" {{ old('active', true) ? 'checked' : '' }}>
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
</div>

<script>
function updateCounter(fieldId, counterId, max){
  const el = document.getElementById(fieldId);
  const countEl = document.getElementById(counterId);
  if(!el || !countEl) return;
  const len = el.value?.length || 0;
  countEl.textContent = `${len}/${max}`;
}

// inicializa contadores com valores antigos
updateCounter('title','titleCount',100);
updateCounter('description','descCount',255);

function formatHexColor(input){
  let v = input.value.trim();
  if(!v) return;
  if(!v.startsWith('#')) v = '#' + v;
  v = v.replace(/[^#A-Fa-f0-9]/g,'');
  if(v.length > 7) v = v.slice(0,7);
  input.value = v;
}
</script>
