# Split archives

`well-known1.rar` and `well-known2.rar` are split into 95 MB parts to fit GitHub's 100 MB file limit.

Rejoin them before extracting:

**Windows (cmd):**
```
copy /b well-known1.rar.part01+well-known1.rar.part02+well-known1.rar.part03+well-known1.rar.part04+well-known1.rar.part05+well-known1.rar.part06+well-known1.rar.part07+well-known1.rar.part08+well-known1.rar.part09+well-known1.rar.part10 well-known1.rar
copy /b well-known2.rar.part01+well-known2.rar.part02+well-known2.rar.part03+well-known2.rar.part04+well-known2.rar.part05+well-known2.rar.part06+well-known2.rar.part07+well-known2.rar.part08+well-known2.rar.part09+well-known2.rar.part10 well-known2.rar
```

**Git Bash / Linux / macOS:**
```
cat well-known1.rar.part* > well-known1.rar
cat well-known2.rar.part* > well-known2.rar
```
