<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\LegalCase;
use App\Models\TemplateCategory;
use App\Models\DocumentTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoLegalEngineSeeder extends Seeder
{
    public function run(): void
    {
        $tenantId = DB::table('tenants')->first()->id ?? 1;
        $adminUser = DB::table('users')->where('role', 'admin')->first();
        if (!$adminUser) return;

        // 1. Demo Court
        $court = DB::table('courts')->where('name', 'المحكمة الابتدائية المدنية بالدار البيضاء')->first();
        if (!$court) {
            $courtId = DB::table('courts')->insertGetId([
                'tenant_id' => $tenantId,
                'uuid' => (string) Str::uuid(),
                'name' => 'المحكمة الابتدائية المدنية بالدار البيضاء',
                'city' => 'الدار البيضاء',
                'type' => 'primary',
                'address' => 'شارع الجيش الملكي، الدار البيضاء',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $courtId = $court->id;
        }

        // 2. Demo Lawyer Profile
        DB::table('lawyer_profiles')->updateOrInsert(
            ['user_id' => $adminUser->id],
            [
                'tenant_id' => $tenantId,
                'uuid' => (string) Str::uuid(),
                'full_name' => 'محمد الوفا',
                'bar_number' => '4567/دب',
                'specialization' => 'القانون المدني والتجاري',
                'office_address' => 'عمارة الاحباس، حي المعاريف، الدار البيضاء',
                'office_phone' => '0522334455',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 3. Demo Client
        $client = Client::firstOrCreate(
            ['email' => 'demo_plaintiff@example.com'],
            [
                'tenant_id' => $tenantId,
                'name' => 'شركة الوفاء للخدمات ش.م',
                'phone' => '0522001122',
                'address' => 'حي الأمل، الدار البيضاء',
                'type' => 'corporate',
                'status' => 'active'
            ]
        );

        // 4. Demo Case
        $case = LegalCase::where('reference_number', '2026/1203/45')->first();
        if (!$case) {
            $case = LegalCase::create([
                'tenant_id' => $tenantId,
                'client_id' => $client->id,
                'title' => 'دعوى استحقاق مبالغ مالية ناتجة عن عقد توريد',
                'description' => 'ملف يتعلق بمطالبة بمستحقات مالية عالقة بذمة المدعى عليه',
                'status' => 'open',
                'court_id' => $courtId,
                'reference_number' => '2026/1203/45',
                'priority' => 'high',
                'started_at' => now(),
            ]);
        }

        // 5. Case Parties
        if (DB::table('case_parties')->where('case_id', $case->id)->count() == 0) {
            DB::table('case_parties')->insert([
                [
                    'tenant_id' => $tenantId,
                    'uuid' => (string) Str::uuid(),
                    'case_id' => $case->id,
                    'type' => 'plaintiff',
                    'full_name' => $client->name,
                    'address' => $client->address,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'tenant_id' => $tenantId,
                    'uuid' => (string) Str::uuid(),
                    'case_id' => $case->id,
                    'type' => 'defendant',
                    'full_name' => 'شركة النور للمقاولات',
                    'address' => 'المنطقة الصناعية، بوسكورة',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // 6. Case Claims
        if (DB::table('case_claims')->where('case_id', $case->id)->count() == 0) {
            DB::table('case_claims')->insert([
                [
                    'tenant_id' => $tenantId,
                    'case_id' => $case->id,
                    'title' => 'أداء مبلغ 500,000 درهم',
                    'content' => 'المبلغ المتبقي من الفاتورة رقم 2025/99',
                    'amount' => 500000,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // 7. Case Fields (Facts and Legal Basis)
        if (DB::table('case_fields')->where('case_id', $case->id)->count() == 0) {
            DB::table('case_fields')->insert([
                [
                    'case_id' => $case->id,
                    'key' => 'facts',
                    'value' => 'حيث أن المدعية قامت بتوريد السلع المتفق عليها في عقد التوريد الموقع بتاريخ 2025/01/10، وحيث أن المدعى عليها تسلمت السلع دون إبداء أي تحفظ، وحيث أنها تماطلت في أداء الدفعة الأخيرة البالغة 500,000 درهم رغم الإنذارات الودية.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'case_id' => $case->id,
                    'key' => 'legal_basis',
                    'value' => 'بناء على الفصول 230 و254 وما يليه من قانون الالتزامات والعقود، وبناء على مقتضيات مدونة التجارة المتعلقة بالوفاء بين التجار.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ]);
        }

        // 8. Generate Document (only if none exists for this case)
        if (DB::table('documents')->where('case_id', $case->id)->count() == 0) {
            $template = DocumentTemplate::where('name', 'like', '%مقال افتتاحي%')->first();
            if ($template) {
                $generator = app(\App\Services\DocumentGeneratorService::class);
                $generator->generate($template->id, $case->id);
            }
        }
    }
}
