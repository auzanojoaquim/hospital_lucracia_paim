<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h4><i class="fas fa-hospital"></i> Hospital Lucrécia Paim</h4>
                    <small>Sistema de Gestão de Recém-Nascidos</small>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= SITE_URL ?>auth/login">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="senha" name="senha" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-sign-in-alt"></i> Entrar
                        </button>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <small>© 2026 Hospital Lucrécia Paim - Angola</small>
                </div>
            </div>
        </div>
    </div>
</div>