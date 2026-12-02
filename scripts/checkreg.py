import re, sys
sys.path.insert(0, '.')
# Parse sederhana: cari blok resource top-level dan field wajib
s = open('app/Tabler/Registry.php', encoding='utf-8').read()
# blok top-level: 12 spasi + 'key' => [
tops = re.findall(r"^            '([a-z_]+)' => \[$", s, re.M)
print("TOP-LEVEL:", len(tops))
want = ['clients','contacts','leads','lead_sources','lead_statuses','items','currencies','tax_rates',
 'ticket_priorities','ticket_statuses','departments','expense_categories','estimates','proposals',
 'contracts','invoices','payments','credit_notes','expenses','projects','tasks','milestones',
 'tickets','time_entries','users','providers','surveys','survey_questions','survey_responses',
 'kb_articles','kb_categories','announcements','blog_categories','blog_posts','calendar_events',
 'canned_responses','discussions','goals','newsletter_subscribers','webhooks','sales','aging',
 'profitability','time']
missing = [w for w in want if w not in tops]
print("MISSING:", missing)
# cek tiap resource wajib punya model+title+columns+sample (kecuali custom clients)
for key in ['tasks','tickets','time_entries','users','surveys','milestones','providers','webhooks','announcements','goals','discussions']:
    m = re.search(r"^            '%s' => \[(.*?)^            \]," % key, s, re.M | re.S)
    body = m.group(1) if m else ''
    has = {k: (k in body) for k in ['model','title','columns','sections','sample']}
    print(key, has)
