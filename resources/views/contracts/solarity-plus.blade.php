<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contract</title>
</head>
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    body, html {
        padding: 0;
        margin: 0;
        font-family: 'poppins';
    }

    h1, b {
        font-weight: normal;
    }

    h2, h3, h4 {
        font-weight: bold;
    }

    p {
        line-height: 1.4;
        margin-bottom: 1.5rem
    }

    .text-primary {
        color: #ffd60d;
    }

    .bg-primary {
        background-color: #ffd60d;
    }

    .bg-white {
        background-color: white;
    }

    .border-primary {
        border-color: #ffd60d;
    }

    .w-100 {
        width: 100%;
    }

    .w-50 {
        width: 40%;
    }

    .section-title {
        border-bottom: 3px solid #ffd60d;
        padding-bottom: 0.7rem;
    }

    .signature-card {
        box-sizing: border-box;
        padding: 1.3rem 1.3rem 4rem;
        background-color: rgb(244, 244, 244);
        border-radius: 1rem;
    }

    .signature-card div {
        margin-bottom: 2px;
    }

</style>
<body>
    <main>
        <section>
            <div class="bg-primary" style="padding: 2rem; text-align: center; height:15rem">
                <img
                src="data:image/png;base64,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"
                width=200 style="margin-bottom: 1rem; margin-top: 1rem"/>
            </div>
            <div class="bg-white" style="border-radius: 2rem; margin: -11rem auto 0 auto;
            padding: 1.7rem 0.8rem; max-width: 700px">
                <h1 style="text-align:center; font-size: 1.7rem; padding: 0 4rem; letter-spacing: 4px;
                word-spacing: 8px; line-height: 1.2; margin-bottom: 4rem">
                    CONTRAT D’ABONNEMENT STATION SOLAIRE SOLARITY
                </h1>
                <p>
                    Entre les soussignés : <br /><br />
                    SOLARITY, 10 chemin de chalezeau 45340 Montliard,<br />
                    représentée par Bruno PITICCO, en sa qualité de Président, <br />
                    ci-après dénommée <b>«SOLARITY»</b>, <br /><br />
                    ET<br /><br />
                    L’abonné: {{$user?->name ?? ""}} <br />
                    résident au: {{$user?->address ?? ""}} <br />
                    ci-après dénommée <b>«le Client»</b>, <br /><br />
                    Il est convenu ce qui suit :
                </p>
                <br /><br />

                <h4 class="section-title">Article 1 - Objet du Contrat</h4>
                <p>
                    Le présent contrat a pour objet de définir les conditions de l’abonnement
                    pour l’acquisition de <strong>({{$order_quantity ?? '1'}})</strong> station(s) solaire plug
                    and play SOLARITY.
                </p>

                <h4 class="section-title">Article 2 - Abonnement et Engagement</h4>
                <p>
                    1. Durée de l’Engagement : L’engagement pour cet abonnement est de 36 mois. <br /><br />
                    2. Montant de l’Abonnement : Le coût mensuel de l’abonnement <br />
                    est de 14,90 euros par station. Si plusieurs stations sont achetées, <br />
                    le prix sera de 14,90 euros par station.
                </p>
                <br /><br /><br />
            </div>
        </section>
        <section>
            <div class="bg-primary" style="padding: 2rem; text-align: center; height:10rem"></div>
            <div class="bg-white" style="border-radius: 2rem; margin: -11rem auto 0 auto;
            padding: 1.7rem 0.8rem; max-width: 700px">

                <h4 class="section-title">Article 3 - Propriété du Produit</h4>
                <p>
                    1. Propriété : La station solaire SOLARITY restera la propriété de SOLARITY
                    tant que le montant
                    total de l’abonnement n’aura pas été entièrement payé. <br /><br />
                    2. Transfert de Propriété : À l’issue des 36 mois d’engagement, et après
                    le paiement complet de toutes les mensualités, la station solaire sera transférée
                    au Client sans frais supplémentaires. Le Client deviendra le propriétaire complet
                    du produit.
                </p>

                <h4 class="section-title">Article 4 - Modalités de Paiement</h4>
                <p>
                    1. Paiement Mensuel : Les paiements seront effectués par prélèvement automatique
                    mensuel. Le premier paiement sera effectué à la date de signature du contrat.<br /><br />
                    2. Retard de Paiement : En cas de retard de paiement, SOLARITY se réserve le
                    droit de suspendre les services associés au produit jusqu’à régularisation de la situation.
                </p>

                <h4 class="section-title">Article 5 - Obligations du Client</h4>
                <p>
                    1. Utilisation du Produit : Le Client s’engage à utiliser la station solaire conformément
                    aux instructions fournies par SOLARITY.<br /><br />
                    2. Maintenance et Entretie* : Le Client est responsable de la maintenance et de
                    l’entretien courant de la station solaire pendant la durée du contrat.
                </p>

                <h4 class="section-title">Article 6 - Résiliation</h4>
                <p>
                    Résiliation Anticipée : En cas de résiliation anticipée par le Client avant la fin de
                    la période d’engagement de 36 mois, le Client restera redevable des mensualités restantes
                    jusqu’à la fin de la période contractuelle.

                </p>

                <h4 class="section-title">Article 7 - Responsabilités et Garanties</h4>
                <p>
                    1. Responsabilité : SOLARITY n›est pas responsable des dommages causés par une
                    utilisation incorrecte ou abusive de la station solaire.<br /><br />
                    2. Garantie : SOLARITY offre une garantie sur la station solaire contre les défauts
                    de fabrication pendant toute la durée du contrat. En complément, la garantie constructeur
                    est de 35 ans sur les panneaux photovoltaïques et de 20 ans sur les onduleurs.
                </p>
                <br />
            </div>
        </section>
        <section>
            <div class="bg-primary" style="padding: 2rem; text-align: center; height:10rem"></div>
            <div class="bg-white" style="border-radius: 2rem; margin: -11rem auto 0 auto;
            padding: 1.7rem 0.8rem; max-width: 700px">

                <h4 class="section-title">Article 8 - Loi Applicable et Juridiction</h4>
                <p>
                    Ce contrat est régi par la loi française. Tout litige relatif à l’interprétation,
                    l’exécution ou la résiliation de ce contrat sera soumis aux tribunaux compétents.
                </p>
                <br /><br /><br /><br /><br /><br /><br />

                <h4 class="section-title">Signatures</h4>

                <br /><br /><br /><br /><br />
                <p>Fait en deux exemplaires à ________ , le {{$date ?? '____'}}</p>
                <br />
                <div class="signature-wrapper">
                    <table width="100%">
                        <tr style="vertical-align:top">
                            <td style="padding-right: 10px">
                                <div class="signature-card">
                                    <h4 style="margin: 0 0 0.5rem">Pour l'entreprise,</h4>
                                    <div>[Nom de l'entreprise]</div>
                                    <div style="border-bottom: 1px solid black; padding-bottom: 1px">
                                        SOLARITY FRANCE
                                    </div>
                                    <div>[Représenté par]</div>
                                    <div style="border-bottom: 1px solid black; padding-bottom: 1px">
                                        BRUNO PITICCO
                                </div>
                                    <div style="opacity: 0.5">Signature</div>
                                    {{-- Render burno signature --}}
                                </div>
                            </td>
                            <td style="padding-left: 10px">
                                <div class="signature-card">
                                    <h4 style="margin: 0 0 0.5rem">Pour le client,</h4>
                                    <div>[Nom et prénom]</div>
                                    <div style="border-bottom: 1px solid black; padding-bottom: 1px">
                                        {{$user?->name ?? ''}}
                                    </div>
                                    <div>[Adresse]</div>
                                    <div style="border-bottom: 1px solid black; padding-bottom: 1px">
                                        {{$user?->address ?? ''}}
                                    </div>
                                    <div style="opacity: 0.5">Signature</div>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
                    <img src="data:image/png;base64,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"
                    width="200" style="float: right; transform: translateY(10rem)"/>
            </div>
        </section>
    </main>
</body>
</html>
