import re
s = open('app/Tabler/Registry.php', encoding='utf-8').read()
keys = sorted(set(re.findall(r"'([a-z_]+)' => \[", s)))
print(len(keys))
for k in keys:
    print(k)
