document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function(e) { // nav-link elementlerini tapir ve her birine click hadisesi verir
        e.preventDefault(); // sehifenin surusmesinin qarsisini alir
        
        document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
        this.classList.add('active'); //evvelce butun linklerden aktiv olan classlari cixarir ve yalniz klik etdikde elave edilir
        
        document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active')); //display none qaydasi ise dusur
        
        const targetId = this.getAttribute('href').substring(1); // id ile active elave edir ve onu gosterir
        document.getElementById(targetId).classList.add('active');
    });
});

/*İstifadəçi "Texnika" linkine klik edir
        ↓
e.preventDefault() → səhifə tullanmır
        ↓
Bütün .nav-link → active çıxarılır
"Texnika" linkə → active əlavə edilir
        ↓
Bütün .section → active çıxarılır (hamısı gizlənir)
        ↓
href="#texnika" → id="texnika" olan bölmə tapılır
        ↓
Həmin bölməyə active əlavə edilir → görünür olur*/