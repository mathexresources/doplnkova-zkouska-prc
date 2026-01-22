# Úkolník (Todo aplikace)

* Každý uživatel si zvolí **čtyřpísmenný kód** (bez diakritiky, malá písmena)
* Tento kód slouží jako **klíč k jeho seznamu úkolů**
* Když zadá stejný kód znovu (i z jiného zařízení), zobrazí se stejné úkoly
* Nový kód = nový prázdný seznam

Příklad kódů:

```
kava
auto
lama
plan
```

---

## Co aplikace umí

* přidávat úkoly
* označit úkol jako hotový
* upravovat text úkolu
* mazat úkoly
* vše se ukládá automaticky na server

---

## Co aplikace NEřeší

* žádné přihlašování
* žádná hesla
* žádné ověřování identity
* kdokoliv, kdo zná kód, vidí stejné úkoly

---

## Technický přehled

* **Frontend:** HTML + JavaScript
* **Backend:** PHP (JSON API)(API v JS nedává smysl)
