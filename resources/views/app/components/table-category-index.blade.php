{{-- Table de categorias --}}
@if($categories instanceof \Illuminate\Pagination\LengthAwarePaginator)
    @php($paginator = $categories)
@else
    @php($paginator = null)
@endif

<div class="card mt-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Categorias</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary">Nova Categoria</a>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control" placeholder="Buscar por título..." oninput="filterTable(this.value)">
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle" id="categoriesTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Cor</th>
                        <th>Título</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>
                            <td>
                                @php($hex = $category->color ? ('#' . ltrim($category->color, '#')) : null)
                                <div class="d-flex align-items-center gap-2">
                                    <span class="d-inline-block rounded-circle" style="width: 16px; height: 16px; background-color: {{ $hex ?? 'transparent' }}; border: 1px solid #888;"></span>
                                    <span class="category-color-text text-muted">{{ $hex ?? '—' }}</span>
                                </div>
                            </td>
                            <td class="category-title">{{ $category->title }}</td>
                            <td>
                                @php($isActive = ($category->active ?? true))
                                <span class="badge {{ $isActive ? 'bg-success' : 'bg-secondary' }}">{{ $isActive ? 'Ativa' : 'Inativa' }}</span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-sm btn-secondary">Ver</a>
                                <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-primary">Editar</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <div class="py-2">
                                    <i class="fa-regular fa-folder-open fa-2x"></i>
                                </div>
                                Nenhuma categoria encontrada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($paginator)
            <div class="d-flex justify-content-center">
                {{ $paginator->links() }}
            </div>
        @endif
    </div>
</div>

<script>
function filterTable(query){
  const q = (query || '').toLowerCase();
  document.querySelectorAll('#categoriesTable tbody tr').forEach(row => {
    const titleCell = row.querySelector('.category-title');
    const colorText = row.querySelector('.category-color-text');
    const text = ((titleCell?.textContent || '') + ' ' + (colorText?.textContent || '')).toLowerCase();
    row.style.display = text.includes(q) ? '' : 'none';
  });
}
</script>