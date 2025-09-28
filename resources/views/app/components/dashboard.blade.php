<div class="row pt-4 mt-3">
    <div class="col-12 col-lg-10 mx-auto">
        <div class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="mb-1"><strong>Dashboard</strong></h1>
                    <small class="text-muted">Seja bem-vindo <strong>{{ auth()->user()->name }}</strong>.</small>
                </div>
                <div class="d-none d-md-block">
                    <i class="fa-solid fa-chart-line fa-lg text-primary"></i>
                </div>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="mb-0">Categorias</h5>
                        <i class="fa-solid fa-tags text-primary"></i>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary">Cadastrar</a>
                        <a href="{{ route('categories.index') }}" class="btn btn-sm btn-secondary">Visualizar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="mb-0">Produtos</h5>
                        <i class="fa-solid fa-box text-primary"></i>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">Cadastrar</a>
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-secondary">Visualizar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="mb-0">Perfil</h5>
                        <i class="fa-solid fa-user text-primary"></i>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('user.edit') }}" class="btn btn-sm btn-primary">Editar Perfil</a>
                        <a href="{{ route('logout') }}" class="btn btn-sm btn-secondary">Sair</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
