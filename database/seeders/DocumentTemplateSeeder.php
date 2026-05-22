<?php

namespace Database\Seeders;

use App\Models\DocumentTemplate;
use Illuminate\Database\Seeder;

class DocumentTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Client Representation Agreement',
                'category' => 'Agreement',
                'tenant_id' => null,
                'content' => "CLIENT REPRESENTATION AGREEMENT

This Agreement is made between Legal Department (the 'Firm') and {{client_name}} (the 'Client') regarding the legal matter titled '{{case_title}}'.

1. SCOPE OF REPRESENTATION:
The Firm is retained to represent the Client in the following matter:
{{case_description}}

2. CLIENT CONTACT INFORMATION:
Email: {{client_email}}
Phone: {{client_phone}}

3. COMMENCEMENT:
This representation officially commenced on {{started_at}}.

4. CASE STATUS:
The current status of this matter is: {{case_status}}.

By signing below, the Client acknowledges and agrees to the terms of this representation.

Client Signature: _______________________
Date: " . date('Y-m-d'),
            ],
            [
                'name' => 'Court Filing Request',
                'category' => 'Court',
                'tenant_id' => null,
                'content' => "TO THE CLERK OF THE COURT:

RE: Filing Request for Case '{{case_title}}'

Dear Clerk,

Please find enclosed the necessary documentation for filing in the above-referenced matter.

PLAINTIFF/DEFENDANT INFORMATION:
Name: {{client_name}}
Contact: {{client_phone}} | {{client_email}}

CASE SUMMARY:
{{case_description}}

The matter was initiated on {{started_at}} and is currently in the '{{case_status}}' phase.

Thank you for your prompt attention to this filing.

Respectfully submitted,
Legal Counsel",
            ],
            [
                'name' => 'Legal Consultation Summary',
                'category' => 'Consultation',
                'tenant_id' => null,
                'content' => "LEGAL CONSULTATION SUMMARY REPORT

DATE: " . date('Y-m-d') . "
CLIENT: {{client_name}}
MATTER: {{case_title}}

SUMMARY OF DISCUSSION:
During our consultation regarding '{{case_description}}', we discussed the legal implications and potential strategies for your case.

CURRENT STATUS:
The case is presently {{case_status}}.

NEXT STEPS:
Based on the information provided, we will proceed with the following actions:
1. Review all evidence related to the case started on {{started_at}}.
2. Contact the Client at {{client_phone}} for further documentation.

Thank you for choosing our firm.

Best regards,
Your Legal Team",
            ],
            [
                'name' => 'Power of Attorney',
                'category' => 'Legal Power',
                'tenant_id' => null,
                'content' => "LIMITED POWER OF ATTORNEY

I, {{client_name}}, residing at the contact information on file (Email: {{client_email}}, Phone: {{client_phone}}), do hereby appoint the Legal Department as my attorney-in-fact for the specific matter of '{{case_title}}'.

POWERS AND DUTIES:
The attorney-in-fact is authorized to act on my behalf in all matters related to:
{{case_description}}

This Power of Attorney shall remain in effect while the case status is '{{case_status}}' or until revoked in writing. This authority was established following the case opening on {{started_at}}.

Executed this " . date('jS') . " day of " . date('F, Y') . ".

Signature: _______________________
{{client_name}}",
            ],
            [
                'name' => 'Debt Collection Notice',
                'category' => 'Collection',
                'tenant_id' => null,
                'content' => "FORMAL NOTICE OF DEBT COLLECTION

RE: Outstanding Balance for {{case_title}}

Dear {{client_name}},

This notice is to inform you that our records indicate an outstanding matter regarding {{case_description}}.

As of today, the status of this file is '{{case_status}}'. This matter was originally recorded on {{started_at}}.

We request that you contact our office at your earliest convenience at {{client_phone}} or via email at {{client_email}} to resolve this matter.

Failure to respond may result in further legal action.

Sincerely,
Accounts Department",
            ],
            [
                'name' => 'Contract Review Report',
                'category' => 'Contract',
                'tenant_id' => null,
                'content' => "CONTRACT REVIEW AND ANALYSIS REPORT

PREPARED FOR: {{client_name}}
CASE REFERENCE: {{case_title}}
DATE OF REVIEW: " . date('Y-m-d') . "

EXECUTIVE SUMMARY:
We have completed the legal review of the contract associated with {{case_description}}.

ANALYSIS:
- The contract was initiated/referred on {{started_at}}.
- Current status of the review: {{case_status}}.

RECOMMENDATIONS:
Please contact us at {{client_phone}} to discuss our findings in detail. We have also sent a summary to {{client_email}}.

Prepared by,
Senior Legal Consultant",
            ],
        ];

        foreach ($templates as $template) {
            DocumentTemplate::create($template);
        }
    }
}
