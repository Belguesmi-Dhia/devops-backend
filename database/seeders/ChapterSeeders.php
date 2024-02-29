<?php

namespace Database\Seeders;

use App\Models\Chapter;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChapterSeeders extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $chapter1 = new Chapter();
        $chapter1->name = "Introduction générale au droit";
        $chapter1->description = "Introduction générale au droit";
        $chapter1->subject_id = 1;
        $chapter1->save();

        $chapter2 = new Chapter();
        $chapter2->name = "Les personnes et les biens";
        $chapter2->description = "Les personnes et les biens";
        $chapter2->subject_id = 1;
        $chapter2->save();

        $chapter3 = new Chapter();
        $chapter3->name = "L’entreprise et les contrats";
        $chapter3->description = "L’entreprise et les contrats";
        $chapter3->subject_id = 1;
        $chapter3->save();

        $chapter4 = new Chapter();
        $chapter4->name = "L’entreprise et ses responsabilités";
        $chapter4->description = "L’entreprise et ses responsabilités";
        $chapter4->subject_id = 1;
        $chapter4->save();

        $chapter5 = new Chapter();
        $chapter5->name = "L’entreprise en société";
        $chapter5->description = "L’entreprise en société";
        $chapter5->subject_id = 2;
        $chapter5->save();

        $chapter6 = new Chapter();
        $chapter6->name = "Les principaux types de sociétés";
        $chapter6->description = "Les principaux types de sociétés";
        $chapter6->subject_id = 2;
        $chapter6->save();

        $chapter7 = new Chapter();
        $chapter7->name = "Économie et monde des affaires";
        $chapter7->description = "Économie et monde des affaires";
        $chapter7->subject_id = 2;
        $chapter7->save();

        $chapter8 = new Chapter();
        $chapter8->name = "Autres types de groupements";
        $chapter8->description = "Autres types de groupements";
        $chapter8->subject_id = 2;
        $chapter8->save();

        $chapter9 = new Chapter();
        $chapter9->name = "Prévention et traitement des difficultés";
        $chapter9->description = "Prévention et traitement des difficultés";
        $chapter9->subject_id = 2;
        $chapter9->save();

        $chapter10 = new Chapter();
        $chapter10->name = "Droit Pénal des groupements d’affaires";
        $chapter10->description = "Droit Pénal des groupements d’affaires";
        $chapter10->subject_id = 2;
        $chapter10->save();

        $chapter11 = new Chapter();
        $chapter11->name = "Introduction droit du travail";
        $chapter11->description = "Introduction droit du travail";
        $chapter11->subject_id = 3;
        $chapter11->save();

        $chapter12 = new Chapter();
        $chapter12->name = "Aspects individuels droit du travail";
        $chapter12->description = "Aspects individuels droit du travail";
        $chapter12->subject_id = 3;
        $chapter12->save();

        $chapter13 = new Chapter();
        $chapter13->name = "Aspects collectifs droit du travail";
        $chapter13->description = "Aspects collectifs droit du travail";
        $chapter13->subject_id = 3;
        $chapter13->save();

        $chapter14 = new Chapter();
        $chapter14->name = "Protection sociale";
        $chapter14->description = "Protection sociale";
        $chapter14->subject_id = 3;
        $chapter14->save();

        $chapter15 = new Chapter();
        $chapter15->name = "Introduction droit fiscal";
        $chapter15->description = "Introduction droit fiscal";
        $chapter15->subject_id = 4;
        $chapter15->save();

        $chapter16 = new Chapter();
        $chapter16->name = "IRPP";
        $chapter16->description = "IRPP";
        $chapter16->subject_id = 4;
        $chapter16->save();

        $chapter17 = new Chapter();
        $chapter17->name = "Prélèvements sociaux";
        $chapter17->description = "Prélèvements sociaux";
        $chapter17->subject_id = 4;
        $chapter17->save();

        $chapter18 = new Chapter();
        $chapter18->name = "IS";
        $chapter18->description = "IS";
        $chapter18->subject_id = 4;
        $chapter18->save();

        $chapter19 = new Chapter();
        $chapter19->name = "TVA";
        $chapter19->description = "TVA";
        $chapter19->subject_id = 4;
        $chapter19->save();

        $chapter20 = new Chapter();
        $chapter20->name = "Taxes sur salaires";
        $chapter20->description = "Taxes sur salaires";
        $chapter20->subject_id = 4;
        $chapter20->save();

        $chapter21 = new Chapter();
        $chapter21->name = "Imposition du patrimoine";
        $chapter21->description = "Imposition du patrimoine";
        $chapter21->subject_id = 4;
        $chapter21->save();

        $chapter22 = new Chapter();
        $chapter22->name = "Contrôle fiscal";
        $chapter22->description = "Contrôle fiscal";
        $chapter22->subject_id = 4;
        $chapter22->save();

        $chapter23 = new Chapter();
        $chapter23->name = "Fondement & Finalités activités éco";
        $chapter23->description = "Fondement & Finalités activités éco";
        $chapter23->subject_id = 5;
        $chapter23->save();

        $chapter24 = new Chapter();
        $chapter24->name = "Fonctionnement économie marché";
        $chapter24->description = "Fonctionnement économie marché";
        $chapter24->subject_id = 5;
        $chapter24->save();

        $chapter25 = new Chapter();
        $chapter25->name = "Acteurs financiers";
        $chapter25->description = "Acteurs financiers";
        $chapter25->subject_id = 5;
        $chapter25->save();

        $chapter26 = new Chapter();
        $chapter26->name = "Régulation publique";
        $chapter26->description = "Régulation publique";
        $chapter26->subject_id = 5;
        $chapter26->save();

        $chapter27 = new Chapter();
        $chapter27->name = "Croissance économique";
        $chapter27->description = "Croissance économique";
        $chapter27->subject_id = 5;
        $chapter27->save();

        $chapter28 = new Chapter();
        $chapter28->name = "Déséquilibres sociaux";
        $chapter28->description = "Déséquilibres sociaux";
        $chapter28->subject_id = 5;
        $chapter28->save();

        $chapter29 = new Chapter();
        $chapter29->name = "Diagnostic Financier";
        $chapter29->description = "Diagnostic Financier";
        $chapter29->subject_id = 6;
        $chapter29->save();

        $chapter30 = new Chapter();
        $chapter30->name = "Politique d’investissement";
        $chapter30->description = "Politique d’investissement";
        $chapter30->subject_id = 6;
        $chapter30->save();

        $chapter31 = new Chapter();
        $chapter31->name = "Politique de financement";
        $chapter31->description = "Politique de financement";
        $chapter31->subject_id = 6;
        $chapter31->save();

        $chapter32 = new Chapter();
        $chapter32->name = "Trésorerie";
        $chapter32->description = "Trésorerie";
        $chapter32->subject_id = 6;
        $chapter32->save();

        $chapter33 = new Chapter();
        $chapter33->name = "Organisations";
        $chapter33->description = "Organisations";
        $chapter33->subject_id = 7;
        $chapter33->save();

        $chapter34 = new Chapter();
        $chapter34->name = "Management Stratégique";
        $chapter34->description = "Management Stratégique";
        $chapter34->subject_id = 7;
        $chapter34->save();

        $chapter35 = new Chapter();
        $chapter35->name = "Management organisationnel";
        $chapter35->description = "Management organisationnel";
        $chapter35->subject_id = 7;
        $chapter35->save();

        $chapter36 = new Chapter();
        $chapter36->name = "Management opérationnel";
        $chapter36->description = "Management opérationnel";
        $chapter36->subject_id = 7;
        $chapter36->save();

        $chapter37 = new Chapter();
        $chapter37->name = "Système d’information";
        $chapter37->description = "Système d’information";
        $chapter37->subject_id = 8;
        $chapter37->save();

        $chapter38 = new Chapter();
        $chapter38->name = "Structuration & traitement dans les organisations";
        $chapter38->description = "Structuration & traitement dans les organisations";
        $chapter38->subject_id = 8;
        $chapter38->save();

        $chapter39 = new Chapter();
        $chapter39->name = "Sécurité et fiabilité des systèmes d’information";
        $chapter39->description = "Sécurité et fiabilité des systèmes d’information";
        $chapter39->subject_id = 8;
        $chapter39->save();

        $chapter40 = new Chapter();
        $chapter40->name = "Introduction";
        $chapter40->description = "Introduction";
        $chapter40->subject_id = 9;
        $chapter40->save();

        $chapter41 = new Chapter();
        $chapter41->name = "Méthode comptable";
        $chapter41->description = "Méthode comptable";
        $chapter41->subject_id = 9;
        $chapter41->save();

        $chapter42 = new Chapter();
        $chapter42->name = "Analyse des opérations courantes";
        $chapter42->description = "Analyse des opérations courantes";
        $chapter42->subject_id = 9;
        $chapter42->save();

        $chapter43 = new Chapter();
        $chapter43->name = "Travaux d’inventaire";
        $chapter43->description = "Travaux d’inventaire";
        $chapter43->subject_id = 9;
        $chapter43->save();

        $chapter44 = new Chapter();
        $chapter44->name = "Comptabilité et environnement numérique";
        $chapter44->description = "Comptabilité et environnement numérique";
        $chapter44->subject_id = 9;
        $chapter44->save();

        $chapter45 = new Chapter();
        $chapter45->name = "Documents de synthèse";
        $chapter45->description = "Documents de synthèse";
        $chapter45->subject_id = 9;
        $chapter45->save();

        $chapter46 = new Chapter();
        $chapter46->name = "Profession Comptable";
        $chapter46->description = "Profession Comptable";
        $chapter46->subject_id = 10;
        $chapter46->save();

        $chapter47 = new Chapter();
        $chapter47->name = "Actif";
        $chapter47->description = "Actif";
        $chapter47->subject_id = 10;
        $chapter47->save();

        $chapter48 = new Chapter();
        $chapter48->name = "Passif";
        $chapter48->description = "Passif";
        $chapter48->subject_id = 10;
        $chapter48->save();

        $chapter49 = new Chapter();
        $chapter49->name = "Charges & produits";
        $chapter49->description = "Charges & produits";
        $chapter49->subject_id = 10;
        $chapter49->save();

        $chapter50 = new Chapter();
        $chapter50->name = "Entités spécifiques";
        $chapter50->description = "Entités spécifiques";
        $chapter50->subject_id = 10;
        $chapter50->save();

        $chapter51 = new Chapter();
        $chapter51->name = "Positionnement et métier";
        $chapter51->description = "Positionnement et métier";
        $chapter51->subject_id = 11;
        $chapter51->save();

        $chapter52 = new Chapter();
        $chapter52->name = "Détermination et Analyse des couts";
        $chapter52->description = "Détermination et Analyse des couts";
        $chapter52->subject_id = 11;
        $chapter52->save();

        $chapter53 = new Chapter();
        $chapter53->name = "Gestion budgétaire";
        $chapter53->description = "Gestion budgétaire";
        $chapter53->subject_id = 11;
        $chapter53->save();

        $chapter54 = new Chapter();
        $chapter54->name = "Outils d’amélioration des performances";
        $chapter54->description = "Outils d’amélioration des performances";
        $chapter54->subject_id = 11;
        $chapter54->save();

        $chapter55 = new Chapter();
        $chapter55->name = "Entreprise";
        $chapter55->description = "Entreprise";
        $chapter55->subject_id = 12;
        $chapter55->save();

        $chapter56 = new Chapter();
        $chapter56->name = "Économie";
        $chapter56->description = "Économie";
        $chapter56->subject_id = 12;
        $chapter56->save();

        $chapter57 = new Chapter();
        $chapter57->name = "Entreprise et son environnement";
        $chapter57->description = "Entreprise et son environnement";
        $chapter57->subject_id = 13;
        $chapter57->save();

        $chapter58 = new Chapter();
        $chapter58->name = "Développement de l’entreprise";
        $chapter58->description = "Développement de l’entreprise";
        $chapter58->subject_id = 13;
        $chapter58->save();

        $chapter59 = new Chapter();
        $chapter59->name = "Financement de l’entreprise";
        $chapter59->description = "Financement de l’entreprise";
        $chapter59->subject_id = 13;
        $chapter59->save();

        $chapter60 = new Chapter();
        $chapter60->name = "De l’entreprise au groupe";
        $chapter60->description = "De l’entreprise au groupe";
        $chapter60->subject_id = 13;
        $chapter60->save();

        $chapter61 = new Chapter();
        $chapter61->name = "Pérennité de l’entreprise";
        $chapter61->description = "Pérennité de l’entreprise";
        $chapter61->subject_id = 13;
        $chapter61->save();

        $chapter62 = new Chapter();
        $chapter62->name = "Association et autres organisations non lucrative";
        $chapter62->description = "Association et autres organisations non lucrative";
        $chapter62->subject_id = 13;
        $chapter62->save();

        $chapter63 = new Chapter();
        $chapter63->name = "La valeur";
        $chapter63->description = "La valeur";
        $chapter63->subject_id = 14;
        $chapter63->save();

        $chapter64 = new Chapter();
        $chapter64->name = "Diagnostic financier approfondi";
        $chapter64->description = "Diagnostic financier approfondi";
        $chapter64->subject_id = 14;
        $chapter64->save();

        $chapter65 = new Chapter();
        $chapter65->name = "Évaluation de l’entreprise";
        $chapter65->description = "Évaluation de l’entreprise";
        $chapter65->subject_id = 14;
        $chapter65->save();

        $chapter66 = new Chapter();
        $chapter66->name = "Investissement et financement";
        $chapter66->description = "Investissement et financement";
        $chapter66->subject_id = 14;
        $chapter66->save();

        $chapter67 = new Chapter();
        $chapter67->name = "Trésorerie";
        $chapter67->description = "Trésorerie";
        $chapter67->subject_id = 14;
        $chapter67->save();

        $chapter68 = new Chapter();
        $chapter68->name = "Ingénierie financière";
        $chapter68->description = "Ingénierie financière";
        $chapter68->subject_id = 14;
        $chapter68->save();

        $chapter69 = new Chapter();
        $chapter69->name = "Modèle d’organisation et de CG";
        $chapter69->description = "Modèle d’organisation et de CG";
        $chapter69->subject_id = 15;
        $chapter69->save();

        $chapter70 = new Chapter();
        $chapter70->name = "Management stratégique";
        $chapter70->description = "Management stratégique";
        $chapter70->subject_id = 15;
        $chapter70->save();

        $chapter71 = new Chapter();
        $chapter71->name = "Conduite du changement";
        $chapter71->description = "Conduite du changement";
        $chapter71->subject_id = 15;
        $chapter71->save();

        $chapter72 = new Chapter();
        $chapter72->name = "Management des RH et compétences";
        $chapter72->description = "Management des RH et compétences";
        $chapter72->subject_id = 15;
        $chapter72->save();

        $chapter73 = new Chapter();
        $chapter73->name = "Opérations de restructuration";
        $chapter73->description = "Opérations de restructuration";
        $chapter73->subject_id = 16;
        $chapter73->save();

        $chapter74 = new Chapter();
        $chapter74->name = "Normes internationales";
        $chapter74->description = "Normes internationales";
        $chapter74->subject_id = 16;
        $chapter74->save();

        $chapter75 = new Chapter();
        $chapter75->name = "Compte de groupe";
        $chapter75->description = "Compte de groupe";
        $chapter75->subject_id = 16;
        $chapter75->save();

        $chapter76 = new Chapter();
        $chapter76->name = "Audit";
        $chapter76->description = "Audit";
        $chapter76->subject_id = 16;
        $chapter76->save();

        $chapter77 = new Chapter();
        $chapter77->name = "Fondamentaux du SI";
        $chapter77->description = "Fondamentaux du SI";
        $chapter77->subject_id = 17;
        $chapter77->save();

        $chapter78 = new Chapter();
        $chapter78->name = "Gouvernnance du SI";
        $chapter78->description = "Gouvernnance du SI";
        $chapter78->subject_id = 17;
        $chapter78->save();

        $chapter79 = new Chapter();
        $chapter79->name = "Gestion de projets SI";
        $chapter79->description = "Gestion de projets SI";
        $chapter79->subject_id = 17;
        $chapter79->save();

        $chapter80 = new Chapter();
        $chapter80->name = "Systeme d’entreprise";
        $chapter80->description = "Systeme d’entreprise";
        $chapter80->subject_id = 17;
        $chapter80->save();

        $chapter81 = new Chapter();
        $chapter81->name = "Gestion de la performance informationnelle";
        $chapter81->description = "Gestion de la performance informationnelle";
        $chapter81->subject_id = 17;
        $chapter81->save();

        $chapter82 = new Chapter();
        $chapter82->name = "Architecture et sécurité des S.I";
        $chapter82->description = "Architecture et sécurité des S.I";
        $chapter82->subject_id = 17;
        $chapter82->save();

        $chapter83 = new Chapter();
        $chapter83->name = "Audit et SI, Conseil & reporting";
        $chapter83->description = "Audit et SI, Conseil & reporting";
        $chapter83->subject_id = 17;
        $chapter83->save();

        $chapter84 = new Chapter();
        $chapter84->name = "Accounting and auditing";
        $chapter84->description = "Accounting and auditing";
        $chapter84->subject_id = 18;
        $chapter84->save();

        $chapter85 = new Chapter();
        $chapter85->name = "Marketing";
        $chapter85->description = "Marketing";
        $chapter85->subject_id = 18;
        $chapter85->save();

        $chapter86 = new Chapter();
        $chapter86->name = "Governance and corporate";
        $chapter86->description = "Governance and corporate";
        $chapter86->subject_id = 18;
        $chapter86->save();

        $chapter87 = new Chapter();
        $chapter87->name = "Management, HR and strategy";
        $chapter87->description = "Management, HR and strategy";
        $chapter87->subject_id = 18;
        $chapter87->save();

        $chapter88 = new Chapter();
        $chapter88->name = "Production";
        $chapter88->description = "Production";
        $chapter88->subject_id = 18;
        $chapter88->save();

        $chapter89 = new Chapter();
        $chapter89->name = "Finance";
        $chapter89->description = "Finance";
        $chapter89->subject_id = 18;
        $chapter89->save();

        $chapter90 = new Chapter();
        $chapter90->name = "Information systems and new technologies";
        $chapter90->description = "Information systems and new technologies";
        $chapter90->subject_id = 18;
        $chapter90->save();

        $chapter91 = new Chapter();
        $chapter91->name = "Exercice de la profession";
        $chapter91->description = "Exercice de la profession";
        $chapter91->subject_id = 19;
        $chapter91->save();

        $chapter92 = new Chapter();
        $chapter92->name = "Éthique et déontologie";
        $chapter92->description = "Éthique et déontologie";
        $chapter92->subject_id = 19;
        $chapter92->save();

        $chapter93 = new Chapter();
        $chapter93->name = "Contrôle de qualité";
        $chapter93->description = "Contrôle de qualité";
        $chapter93->subject_id = 19;
        $chapter93->save();

        $chapter94 = new Chapter();
        $chapter94->name = "Responsabilités du professionnels";
        $chapter94->description = "Responsabilités du professionnels";
        $chapter94->subject_id = 19;
        $chapter94->save();

        $chapter95 = new Chapter();
        $chapter95->name = "Cadre général de la mission";
        $chapter95->description = "Cadre général de la mission";
        $chapter95->subject_id = 20;
        $chapter95->save();

        $chapter96 = new Chapter();
        $chapter96->name = "Contrôle interne";
        $chapter96->description = "Contrôle interne";
        $chapter96->subject_id = 20;
        $chapter96->save();

        $chapter97 = new Chapter();
        $chapter97->name = "Mission d’audit";
        $chapter97->description = "Mission d’audit";
        $chapter97->subject_id = 20;
        $chapter97->save();

        $chapter98 = new Chapter();
        $chapter98->name = "Autres missions";
        $chapter98->description = "Autres missions";
        $chapter98->subject_id = 20;
        $chapter98->save();

        $chapter99 = new Chapter();
        $chapter99->name = "Audit & examen limité";
        $chapter99->description = "Audit & examen limité";
        $chapter99->subject_id = 20;
        $chapter99->save();

        $chapter100 = new Chapter();
        $chapter100->name = "Missions dans un contexte international";
        $chapter100->description = "Missions dans un contexte international";
        $chapter100->subject_id = 20;
        $chapter100->save();
    }
}
