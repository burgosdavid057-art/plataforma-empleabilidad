"""
Script de capturas para demo de la Plataforma de Empleabilidad
Flujo completo: Admin → Candidato (Sofia) → Empresa (TechCol)
"""
from playwright.sync_api import sync_playwright
import os, time

BASE = "http://127.0.0.1:8000"
OUT  = os.path.join(os.path.dirname(__file__), "demo_shots")
os.makedirs(OUT, exist_ok=True)

def shot(page, name, full=True):
    path = os.path.join(OUT, f"{name}.png")
    page.screenshot(path=path, full_page=full)
    print(f"  OK  {name}.png")
    return path

def login(page, email, password):
    page.goto(f"{BASE}/login")
    page.wait_for_load_state("networkidle")
    page.fill('input[name=email]', email)
    page.fill('input[name=password]', password)
    page.click('button[type=submit]')
    page.wait_for_load_state("networkidle")

def logout(page):
    # POST logout
    page.evaluate("""() => {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/logout';
        const token = document.querySelector('meta[name=csrf-token]');
        if (token) {
            const inp = document.createElement('input');
            inp.name = '_token'; inp.value = token.content; inp.type = 'hidden';
            form.appendChild(inp);
        }
        document.body.appendChild(form);
        form.submit();
    }""")
    try:
        page.wait_for_url(f"{BASE}/login", timeout=8000)
    except:
        page.goto(f"{BASE}/login")
        page.wait_for_load_state("networkidle", timeout=8000)

with sync_playwright() as pw:
    browser = pw.chromium.launch(headless=True)
    ctx     = browser.new_context(viewport={"width": 1440, "height": 900})
    page    = ctx.new_page()

    # ─────────────────────────────────────────
    # 1. GUEST – Login & Register
    # ─────────────────────────────────────────
    print("\n[1/3] Vistas de autenticación")
    page.goto(f"{BASE}/login")
    page.wait_for_load_state("networkidle")
    shot(page, "01_login")

    page.goto(f"{BASE}/register")
    page.wait_for_load_state("networkidle")
    shot(page, "02_register")

    # ─────────────────────────────────────────
    # 2. ADMIN
    # ─────────────────────────────────────────
    print("\n[2/3] Admin")
    login(page, "admin@empleabilidad.co", "Admin123!")
    shot(page, "03_admin_dashboard")

    page.goto(f"{BASE}/admin/users")
    page.wait_for_load_state("networkidle")
    shot(page, "04_admin_users")

    page.goto(f"{BASE}/admin/evaluations")
    page.wait_for_load_state("networkidle")
    shot(page, "05_admin_evaluations")

    logout(page)

    # ─────────────────────────────────────────
    # 3. CANDIDATO – Sofia
    # ─────────────────────────────────────────
    print("\n[3/5] Candidato – Sofia")
    login(page, "sofia@candidato.co", "Candidato123!")
    shot(page, "06_candidato_dashboard")

    page.goto(f"{BASE}/candidate/profile")
    page.wait_for_load_state("networkidle")
    shot(page, "07_candidato_perfil")

    page.goto(f"{BASE}/candidate/vacancies")
    page.wait_for_load_state("networkidle")
    shot(page, "08_candidato_vacantes")

    # Abrir primera vacante
    first_link = page.locator('a[href*="/candidate/vacancies/"]').first
    href = first_link.get_attribute("href")
    page.goto(href)
    page.wait_for_load_state("networkidle")
    shot(page, "09_candidato_vacante_detalle")

    page.goto(f"{BASE}/candidate/evaluation")
    page.wait_for_load_state("networkidle")
    shot(page, "10_candidato_evaluacion_inicio")

    page.goto(f"{BASE}/candidate/report/2")
    page.wait_for_load_state("networkidle")
    shot(page, "11_candidato_reporte")

    # Evaluacion activa (show)
    page.goto(f"{BASE}/candidate/evaluation/2")
    page.wait_for_load_state("networkidle")
    shot(page, "10b_candidato_evaluacion_show")

    logout(page)

    # ─────────────────────────────────────────
    # 4. EMPRESA – TechCol
    # ─────────────────────────────────────────
    print("\n[4/5] Empresa – TechCol")
    login(page, "empresa@techcol.co", "Empresa123!")
    shot(page, "12_empresa_dashboard")

    page.goto(f"{BASE}/company/vacancies")
    page.wait_for_load_state("networkidle")
    shot(page, "13_empresa_vacantes")

    # Primera vacante → postulantes
    first_vac = page.locator('a[href*="/applicants"]').first
    if first_vac.count() > 0:
        href = first_vac.get_attribute("href")
        page.goto(href)
        page.wait_for_load_state("networkidle")
        shot(page, "14_empresa_postulantes")

    # Buscar candidatos
    page.goto(f"{BASE}/company/candidates")
    page.wait_for_load_state("networkidle")
    shot(page, "15_empresa_candidatos")

    # Ver perfil de Sofia (id 2)
    page.goto(f"{BASE}/company/candidates/2")
    page.wait_for_load_state("networkidle")
    shot(page, "16_empresa_candidato_perfil")

    # AI Ranking – primera vacante
    page.goto(f"{BASE}/company/vacancies")
    page.wait_for_load_state("networkidle")
    ai_link = page.locator('a[href*="ai-ranking"]').first
    if ai_link.count() > 0:
        href = ai_link.get_attribute("href")
        page.goto(href)
        page.wait_for_load_state("networkidle", timeout=60000)
        shot(page, "17_empresa_ai_ranking", full=True)

    logout(page)

    browser.close()
    print(f"\nCapturas guardadas en: {OUT}")
    print(f"Total: {len(os.listdir(OUT))} imagenes")
