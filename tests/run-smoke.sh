#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
asc_tmp="$(mktemp -d)"
asc_pid=''
trap 'if [ -n "$asc_pid" ]; then kill "$asc_pid" 2>/dev/null || true; fi; rm -rf "$asc_tmp"' EXIT
export APP_ENV=testing APP_DEBUG=false SESSION_SECURE_COOKIE=false
# Do not send actual email while exercising invitation and reset flows.
export MAIL_MAILER=array
export ASC_PRIVATE_STORAGE="$asc_tmp/files"
export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
export ASC_TEST_URL="${ASC_TEST_URL:-http://127.0.0.1:8924}"
export APP_URL="$ASC_TEST_URL"
export DB_CONNECTION="${ASC_SMOKE_DB_CONNECTION:-mysql}"
: "${DB_DATABASE:?Informe um banco de testes vazio e exclusivo}"
php artisan migrate --force
php -r 'require "vendor/autoload.php"; $app=require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); Illuminate\Support\Facades\DB::transaction(function(){ $tenant=Illuminate\Support\Facades\DB::table("tenants")->where("slug","asc")->first(); $id=Illuminate\Support\Facades\DB::table("users")->insertGetId(["name"=>"Admin teste","email"=>"admin@example.test","password"=>Illuminate\Support\Facades\Hash::make("SmokeTestPass123"),"role"=>"admin","active"=>true,"created_at"=>now(),"updated_at"=>now()]); Illuminate\Support\Facades\DB::table("tenant_user")->insert(["tenant_id"=>$tenant->id,"user_id"=>$id,"role"=>"admin","active"=>true,"joined_at"=>now(),"created_at"=>now(),"updated_at"=>now()]); $other=Illuminate\Support\Facades\DB::table("tenants")->insertGetId(["name"=>"Imobiliária Fictícia","slug"=>"teste-outro-tenant","status"=>"active","timezone"=>"America/Sao_Paulo","created_at"=>now(),"updated_at"=>now()]); $person=Illuminate\Support\Facades\DB::table("people")->insertGetId(["tenant_id"=>$other,"name"=>"Pessoa de Outro Tenant","created_at"=>now(),"updated_at"=>now()]); $user=Illuminate\Support\Facades\DB::table("users")->insertGetId(["name"=>"Admin tenant 2","email"=>"admin2@example.test","password"=>Illuminate\Support\Facades\Hash::make("SmokeTestPass456"),"role"=>"admin","active"=>true,"created_at"=>now(),"updated_at"=>now()]); Illuminate\Support\Facades\DB::table("tenant_user")->insert(["tenant_id"=>$other,"user_id"=>$user,"role"=>"admin","active"=>true,"joined_at"=>now(),"created_at"=>now(),"updated_at"=>now()]); Illuminate\Support\Facades\DB::table("properties")->insert(["tenant_id"=>$other,"title"=>"Imóvel isolado","reference"=>"TENANT-2","person_id"=>$person,"city"=>"Salvador","district"=>"Teste","purpose"=>"venda","price"=>100000,"status"=>"available","published"=>true,"created_at"=>now(),"updated_at"=>now()]); });'
php artisan legaliza:demo admin@example.test
php artisan legaliza:demo admin@example.test
php -S "${ASC_TEST_URL#http://}" -t public tests/router.php > "$asc_tmp/server.log" 2>&1 &
asc_pid=$!
for attempt in {1..20}; do
    if curl --silent --fail "$ASC_TEST_URL/up" >/dev/null; then break; fi
    sleep 0.3
done
# Wait for the real one-minute login throttle between independent suites.
# Do not disable or clear the application's rate limiter.
if ! (python3 tests/smoke.py && sleep 61 && python3 tests/legaliza_smoke.py); then
    cat "$asc_tmp/server.log"
    exit 1
fi
