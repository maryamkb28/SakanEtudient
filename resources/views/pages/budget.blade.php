@extends('layouts.app')

@section('title', 'Mon budget')

@section('content')
    <h1 class="section-title" style="margin-top:0">Mon budget mensuel</h1>
    <p class="muted" style="margin-top:.5rem">Calculez le coût réel de votre vie d'étudiant, pas seulement le loyer.</p>

    <div class="split" style="margin-top:1.5rem">
        <section class="panel" id="budget">
            <h2 class="panel-title">Mes dépenses</h2>
            <div class="budget-grid">
                <label>Loyer <input type="number" min="0" value="0" data-b></label>
                <label>Eau + électricité <input type="number" min="0" value="0" data-b></label>
                <label>Internet <input type="number" min="0" value="0" data-b></label>
                <label>Transport <input type="number" min="0" value="0" data-b></label>
                <label>Nourriture <input type="number" min="0" value="0" data-b></label>
                <label>Téléphone <input type="number" min="0" value="0" data-b></label>
                <label>Autres <input type="number" min="0" value="0" data-b></label>
            </div>
        </section>

        <aside class="panel">
            <h2 class="panel-title">Résultat</h2>

            <label class="field">Mon budget disponible (MAD / mois)
                <input type="number" min="0" value="0" id="available">
            </label>

            <p class="budget-total">Total : <strong id="total">0</strong> MAD / mois</p>
            <p class="budget-total" id="remaining-box">Reste : <strong id="remaining">0</strong> MAD</p>
            <p class="muted" id="advice" style="margin-top:1rem"></p>
        </aside>
    </div>

    <script>
        const inputs = document.querySelectorAll('#budget [data-b]');
        const available = document.getElementById('available');
        const totalEl = document.getElementById('total');
        const remainingEl = document.getElementById('remaining');
        const advice = document.getElementById('advice');

        function fmt(n) { return Math.round(n).toLocaleString('fr-FR'); }

        function calc() {
            const total = [...inputs].reduce((s, i) => s + (parseFloat(i.value) || 0), 0);
            const budget = parseFloat(available.value) || 0;
            const rest = budget - total;

            totalEl.textContent = fmt(total);
            remainingEl.textContent = fmt(rest);

            if (budget === 0) {
                advice.textContent = 'Indiquez votre budget disponible pour voir ce qu\'il vous reste.';
            } else if (rest < 0) {
                advice.textContent = 'Vos dépenses dépassent votre budget. Cherchez un logement moins cher ou partagez-le (colocation).';
            } else {
                advice.textContent = 'Votre budget couvre vos dépenses. Gardez une marge pour les imprévus.';
            }
        }

        inputs.forEach(i => i.addEventListener('input', calc));
        available.addEventListener('input', calc);
        calc();
    </script>
@endsection
