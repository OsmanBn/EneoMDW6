<?php

namespace Modules\RH\Database\Seeders;

use App\Region;
use App\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;
use Modules\RH\Entities\Ast;
use Modules\RH\Entities\Besoin;
use Modules\RH\Entities\Categorie;
use Modules\RH\Entities\Critique;
use Modules\RH\Entities\Demande;
use Modules\RH\Entities\Feuille;
use Modules\RH\Entities\Fonction;
use Modules\RH\Entities\Grade;
use Modules\RH\Entities\Ressource;

class RHDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // $this->call("OthersTableSeeder");

        //On crée les grades
        $items = [
            "CD1",
            "TE2",
            "CO2",
            "C01",
            "AE2",
            "CG3",
            "CAS",
            "CG2",
            "TS1",
            "TS2",
            "TE1",
            "TA",
            "C02",
            "CG1",
            "CO1"
        ];
        foreach ($items as $item){
            Grade::create(['name'=>$item]);
        }
        //On crée les ast
        $items = [
            "4P"
        ];
        foreach ($items as $item){
            Ast::create(['name'=>$item]);
        }
        //On crée les catégories
        $items = [
            "CADRE",
            "TECH",
            "EO"
        ];
        foreach ($items as $item){
            Categorie::create(['name'=>$item]);
        }
        //On crée les catégories
        $items = [
            ["E589","NGONGANG SALENG Génie Claudette"],
            ["E885","LONGUE Gérard"],
            ["M44003","MISSING Jean Noel"],
            ["D264","MAHAMAT ABAMET"],
            ["D434","NKEMBE"],
            ["C805","NGANG FIRMIN"],
            ["B940","ARREY ARREY John"],
            ["M42866","MADENG Thomas Eric"],
            ["M42828","NYAMA BISSONGO Martin"],
            ["C306","HAPPY Medard"],
            ["M30786","ESSOMBA Daniel Bienvenu"],
            ["D440","MENDOU'A MENGOUMOU Mariane"],
            ["M20161","NANA NGAPETH Arlette Sylvie"],
            ["M41345","NGASSA NGOUMEN Dimitri"],
            ["D408","KOSSO ROGER JUSTIN"],
            ["E076","Maxime OBAM"],
            ["E908","Thomas BITOMO BITOMO  "],
            ["D632","Ambroise TSALA"],
            ["M29074","EYONG MANYU Divine"],
            ["C0911","Patrice LOGMO"],
            ["M40902","ONGUENE MBALLA Cyrille"],
            ["19176","LOBE MBONGO Jacques"],
            ["M36594","MIYEMECK Nicole Adèle Cécile"],
            ["M20243","NGO NGWET Epse NDJON Thérèse Emmanuelle"],
            ["A518","EYIKE Laurent"],
            ["E933","AWA Pascal"],
            ["C090","DJOUBAIROU BAINANI"],
            ["C073","EKOLLE Jules Olivie"],
            ["M36393","MBADI Emmanuel Gabriel"],
            ["F217","NDJEUTCHOU JEUMDJEU Valery"],
            ["F218","NKUIGNE FOTSING Constant Désiré"],
            ["M42786","BIKANDA PACKO Julien Clotaire"],
            ["M40445","BIKOI NKAM André Sylvestre"],
            ["59","NYANGOUA épse DJEUMEN Pulchérie"],
            ["D859","DJAGUEYE OWONA Modeste"],
            ["D456","NGO NACK Dieudonné"],
            ["M38552","NDJOH PRISO Alexandre"],
            ["D992","MPECKE EKAMBI "],
            ["C214","ATEBA BELINGA"],
            ["D764","NGUEM Thomas Roger"],
            ["M23067","ELESSA NGOUBO Richard"],
            ["M40455","CHECK Emmanuel TIFUH"],
            ["19187","DEME Pascal"],
            ["C592","BWEMBA MAX"],
            ["M43035","NANKAP TCHONANG Sephora Vannessa"],
            ["M38855","EGBE MANYI EPSE AYUK Israël"],
            ["M20221","BIKILLA BOUMBE Arnaud Valère"],
            ["M20136","KAKO Francois"],
            ["D079","ONDO Jean Bebey"],
            ["M36382","DJECKY EBOLLO Ebenezer Donald"],
            ["F195","MASSENG MAAH Saadrack"],
            ["M38510","NGUEMEDJIO Yanick"],
            ["M38496","LACKO Franck Ulrich"],
            ["F096","NGONO ZE epse NYADA AMBASSA Viviane"],
            ["M44003","DOME EKEDI MASSUKE épse BIKILLA Cathérine"],
            ["D522","MONI ABANG epse MFEGUE Monique"],
            ["M43034","DIPENDE NGOTTE Martin"],
            ["16039","EPEE MOUEN Guy Laurent"],
            ["F237","TCHAKOUTIO NGOKO Romeo Gael"],
            ["M20224","TCHOUANTEUN NOUKAM Gerard"],
            ["M41835","NGIMUT Rohmer Sylvain"],
            ["20288","NDZANA Charles Maximilien"],
            ["M26358","NJOHA'A BODOULE Gaétan Saens"],
            ["B051","EBOUM LEON"],
            ["M42763","MOGOU Justin"],
            ["M29075","HADEUNEU PESQUIDOUX"],
            ["F2232","NTAMACK STEFANE MAXIME"],
            ["C466","ONANA Philippe"],
            ["D386","BILLE Etienne"],
            ["M42817","NOUBOU NGOMSEU Merlins Pollens"],
            ["E488","YOUDOU GERMAIN"]

        ];
        foreach ($items as $item){
            Ressource::create(['matricule'=>$item[0],'name'=>$item[1],'id_grade'=>random_int(1,Grade::count())]);
        }
        //On crée les fonctions
        $items = [
            [1,"Directeur Régional Sanaga Océan"],
            [1,"Assistance Administrative"],
            [1,"Chargé de l'analyse et l'amélioration continue des performances"],
            [1,"Coordonateur de sécurité"],
            [1,"Agent de Liaison"],
            [2,"Attaché Distribution"],
            [2,"Chargé des Engagements et Analyse des Performances Techniques"],
            [2,"Chargé des Accroissements des Ventes et Analyses Commerciales"],
            [2,"Chargé du Suivi des Projets et Audits"],
            [3,"Responsable des Opérations Techniques"],
            [3,"Chargé de la Planification et du Reporting des Activités Techniques"],
            [3,"Programmeur et Ordonnaceur des travaux de maintenance"],
            [4,"Responsable Maintenance"],
            [4,"Contrôleur Principal des travaux de Maintenance"],
            [4,"Technicien Electricien de distribution Niv. 2 (Contrôleur Travaux Assistant)"],
            [4,"Electricien de distribution Niv. 2 (Suivi Travaux)"],
            [4,"Contrôleur Principal des travaux d'élagage"],
            [4,"Electricien de distribution Niv. 2 (Suivi Elagage)"],
            [5,"Responsable Etudes et Travaux"],
            [5,"Technicien Dessinateur Projecteur"],
            [5,"Electricien de distribution Niv. 2"],
            [5,"Contrôleur de travaux  Niv. 3 (GIS)"],
            [5,"Contrôleur de travaux  Niv. 2 (Opérateur GIS)"],
            [6,"Responsable des Opérations Commerciales"],
            [6,"Chargé du Suivi des Projets de Normalisation"],
            [7,"Responsable Facturation Customer Care et Recouvrement"],
            [7,"Chargé de la Gestion clientèle Niv.2"],
            [7,"Technicien de la Gestion clientèle Niv.3  (Traitement anomalies)"],
            [7,"Employé Gestion de la Clientèle Niv.2"],
            [8,"Responsable Clients Gros BT/ MT et Clients Spéciax"],
            [8,"Chargé des clients regroupes"],
            [8,"Chargé des Clients MT"],
            [8,"Responsable Normalisation et Contrôles"],
            [8,"Technicien Electricien de distribution Niv. 2"],
            [8,"Electricien de distribution Niv. 3"],
            [8,"Electricien de distribution Niv. 2"],
            [9,"Responsable Suivi Eclairage Public"],
            [9,"Technicien Electricien de distribution Niv. 2"],
            [9,"Electricien de distribution Niv. 2"],
            [10,"Responsable exploitation Edéa"],
            [10,"Chargé des  Analyse des Performances Technico-commerciales"],
            [10,"Agent de Liaison"],
            [11,"Responsable Reading Center"],
            [11,"Technicien Assistant Gestion Clientèle"],
            [11,"Technicien Assistant Gestion Clientèle (Contrôle de la relève)"],
            [12,"Responsable Branchements Neufs et Normalisation"],
            [12,"Electricien de distribution Niv. 3"],
            [12,"Electricien de distribution Niv. 2"],
            [13,"Responsable Pôle Activtés Techniques Sanaga"],
            [14,"Technicien Electricien de Distribution Niv. 2 EDEA"],
            [14,"Electricien de Distribution Niv.3 EDEA"],
            [14,"Electricien de Distribution Niv.2 EDEA"],
            [15,"Technicien Electricien de Distribution Niv. 2 POUMA"],
            [15,"Electricien de Distribution Niv.3 POUMA"],
            [15,"Electricien de Distribution Niv.2 POUMA"],
            [16,"Technicien Electricien de Distribution Niv. 2 DIZANGUE & MOUANKO"],
            [16,"Electricien de Distribution Niv.2 DIZANGUE & MOUANKO"],
            [17,"Chef d'Agence d'Edéa"],
            [18,"Responsable Gestion Clientèle Niv. 2"],
            [18,"Employé de Gestion Clientèle Niv. 3"],
            [18,"Employé de Gestion Clientèle Niv. 2"],
            [19,"Responsable Recouvrement Niv. 2"],
            [19,"Employé de Gestion Clientèle Niv. 3"],
            [19,"Employé de Gestion Clientèle Niv. 2"],
            [20,"Chef de Centre de Pouma"],
            [21,"Responsable Gestion clientèle Niv. 1 POUMA"],
            [21,"Employé de Gestion Clientèle Niv. 2"],
            [22,"Responsable Recouvrement Niv. 1 POUMA"],
            [22,"Employé de Gestion Clientèle Niv. 2"],
            [23,"Chef de Centre DE DIZANGUE & MOUANKO"],
            [24,"Employé de Gestion Clientèle Niv. 2"],
            [25,"Employé de Gestion Clientèle Niv. 2"],
            [26,"Chef de Bureau de NGAMBE"],
            [26,"Employé de Gestion Clientèle Niv. 2"],
            [27,"Chef de Bureau de MESSONDO"],
            [27,"Employé de Gestion Clientèle Niv. 2"],
            [28,"Responsable Exploitation Kribi"],
            [28,"Chargé des  Analyse des Performances Technico-commerciales"],
            [28,"Agent de Liaison"],
            [29,"Responsable Facturation OCEAN (Poste par Transition)"],
            [29,"Responsable Reading Center"],
            [29,"Technicien Assistant Gestion Clientèle"],
            [29,"Technicien Assistant Gestion Clientèle (Contrôle de la relève)"],
            [30,"Responsable Branchements Neufs et Normalisation"],
            [30,"Electricien de distribution Niv. 3"],
            [30,"Electricien de distribution Niv. 2"],
            [31,"Responsable Pôle Activtés Techniques OCEAN"],
            [32,"Technicien Electricien de Distribution Niv. 2 KRIBI"],
            [32,"Electricien de Distribution Niv.3 KRIBI"],
            [32,"Electricien de Distribution Niv.2 KRIBI"],
            [33,"Technicien Electricien de Distribution Niv. 1 NYETE"],
            [33,"Electricien de Distribution Niv.2 NYETE"],
            [34,"Electricien de Distribution Niv.3 CAMPO"],
            [34,"Electricien de Distribution Niv.2 CAMPO"],
            [35,"Chef d'Agence de Kribi"],
            [36,"Responsable Gestion Clientèle Niv. 2"],
            [36,"Employé de Gestion Clientèle Niv. 3"],
            [36,"Employé de Gestion Clientèle Niv. 2"],
            [37,"Responsable Recouvrement Niv. 2"],
            [37,"Employé de Gestion Clientèle Niv. 3"],
            [37,"Employé de Gestion Clientèle Niv. 2"],
            [38,"Chef de Centre de NYETE"],
            [39,"Employé de Gestion Clientèle Niv. 2"],
            [40,"Employé de Gestion Clientèle Niv. 2"],
            [41,"Chef de Bureau de CAMPO"],
            [41,"Employé de Gestion Clientèle Niv. 2"],
            [42,"Responsable Exploitation ESEKA"],
            [42,"Chargé des  Analyse des Performances Technico-commerciales"],
            [42,"Agent de Liaison"],
            [43,"Responsable Reading Center"],
            [43,"Technicien Assistant Gestion Clientèle (Contrôle de la relève)"],
            [44,"Responsable Branchements Neufs et Normalisation"],
            [44,"Electricien de distribution Niv. 3"],
            [44,"Electricien de distribution Niv. 2"],
            [45,"Responsable Pôle Activtés Techniques NYONG"],
            [46,"Technicien Electricien de Distribution Niv. 1 ESEKA"],
            [46,"Electricien de Distribution Niv.3 ESEKA"],
            [46,"Electricien de Distribution Niv.2 ESEKA"],
            [47,"Technicien Assistant Electricien de Distribution BOUMNYEBEL"],
            [47,"Electricien de Distribution Niv.2 BOUMNYEBEL"],
            [48,"Chef d'Agence d'ESEKA"],
            [49,"Responsable Gestion Clientèle Niv. 2"],
            [49,"Employé de Gestion Clientèle Niv. 3"],
            [49,"Employé de Gestion Clientèle Niv. 2"],
            [50,"Responsable Recouvrement Niv. 2"],
            [50,"Employé de Gestion Clientèle Niv. 3"],
            [50,"Employé de Gestion Clientèle Niv. 2"],
            [51,"Chef de Centre de BOUMNYEBEL"],
            [52,"Responsable Gestion clientèle Niv. 1 BOUMNYEBEL"],
            [52,"Employé de Gestion Clientèle Niv. 2"],
            [53,"Responsable Recouvrement Niv. 1 BOUMNYEBEL"],
            [53,"Employé de Gestion Clientèle Niv. 2"],
            [54,"Chef de bureau de BOT-MAKAK"],
            [54,"Employé de Gestion Clientèle Niv. 2"]
        ];
        foreach ($items as $item){
            Fonction::create(['id_feuille'=>$item[0],'name'=>$item[1]]);
        }
        //On crée les critique
        $items = [
            [3,'Faible'],
            [6,'Moyen'],
            [9,'Haut'],
            [12,'Critique']
        ];
        foreach ($items as $item){
            Critique::create(['level'=>$item[0],'name'=>$item[1]]);
        }

        //On crée les feuilles
        $items = [
            [0,7,"DIRECTION REGIONALE SANAGA OCEAN"],
            [1,7,"ATTACHE DISTRIBUTION ET COMMERCIAL DRSANO"],
            [2,7,"Opérations Techniques"],
            [3,7,"Maintenance des reseaux"],
            [3,7,"Etudes et Travaux"],
            [2,7,"Opérations Commerciales"],
            [6,7,"Facturation et Recouvrement"],
            [6,7,"Clients Spéciaux Contrôle et Normalisation"],
            [6,7,"Suivi de l'éclairage Public"],
            [1,7,"EXPLOITATION EDEA"],
            [10,7,"FACTURATION SANAGA"],
            [10,7,"BRANCHEMENTS NEUFS ET NORMALISATION SANAGA"],
            [10,7,"POLES ACTIVITES TECHNIQUES SANAGA"],
            [13,7,"Exploitation Technique Edéa"],
            [13,7,"Exploitation Technique POUMA"],
            [13,7,"Exploitation Technique DIZANGUE & MOUANKO"],
            [10,7,"AGENCE D'EDEA"],
            [17,7,"Gestion clientèle Edéa"],
            [17,7,"Recouvrement Edéa"],
            [10,7,"CENTRE DE POUMA"],
            [20,7,"Gestion Clientèle Pouma"],
            [20,7,"Recouvrement Pouma"],
            [10,7,"CENTRE DE DIZANGUE & MOUANKO"],
            [23,7,"Gestion Clientèle DIZANGUE & MOUANKO"],
            [23,7,"Recouvrement DIZANGUE & MOUANKO"],
            [10,7,"BUREAU DE NGAMBE"],
            [10,7,"BUREAU DE MESSONDO"],
            [1,7,"EXPLOITATION KRIBI"],
            [28,7,"FACTURATION OCEAN"],
            [28,7,"BRANCHEMENTS NEUFS ET NORMALISATION OCEAN"],
            [28,7,"POLES ACTIVITES TECHNIQUES OCEAN"],
            [31,7,"Exploitation Technique Kribi"],
            [31,7,"Exploitation Technique NYETE"],
            [31,7,"Exploitation Technique CAMPO"],
            [28,7,"AGENCE DE KRIBI"],
            [35,7,"Gestion clientèle Kribi"],
            [35,7,"Recouvrement Kribi"],
            [28,7,"CENTRE DE NYETE"],
            [38,7,"Gestion Clientèle NYETE"],
            [38,7,"Recouvrement NYETE"],
            [28,7,"BUREAUDE  CAMPO"],
            [1,7,"EXPLOITATION ESEKA"],
            [42,7,"FACTURATION NYONG"],
            [42,7,"BRANCHEMENTS NEUFS ET NORMALISATION NYONG"],
            [42,7,"POLES ACTIVITES TECHNIQUES NYONG"],
            [45,7,"Exploitation Technique ESEKA"],
            [45,7,"Exploitation Technique BOUMNYEBEL"],
            [42,7,"AGENCE D'ESEKA"],
            [48,7,"Gestion clientèle Eséka"],
            [48,7,"Recouvrement Eséka"],
            [42,7,"CENTRE DE BOUMNYEBEL"],
            [51,7,"Gestion Clientèle BOUMNYEBEL"],
            [51,7,"Recouvrement BOUMNYEBEL"],
            [42,7,"BUREAU DE BOT-MAKAK"],
            [0,6,"DIRECTION REGIONALE OUEST ET NORD OUEST"],
            [0,3,"DIRECTION REGIONALE CENTRE"],
            [0,5,"DIRECTION REGIONALE NORD EXTREME NORD ET ADAMAOUA"],
            [0,1,"DIRECTION CUD"],
            [0,2,"DIRECTION CUY"],
            [0,8,"DIRECTION REGIONALE SOM"],
            [0,9,"DIRECTION REGIONALE SM"],
            [0,4,"DIRECTION REGIONALE EST"],
            [0,1,"DIRECTION STAFF"]
        ];
        foreach ($items as $item){
            Feuille::create(['id_parent'=>$item[0],'name'=>$item[2],'id_region'=>$item[1]]);
        }

        //On crée les statuts des besoins
        $items = [
            "En cours",
            "Rejetée",
            "Validée",
            "Recrutement",
        ];
        foreach ($items as $item){
            Demande::create(['name'=>$item]);
        }
        
        $items = [
            "KRIBI",
            "EDEA",
            "POUMA",
            "DIZANGUE",
            "NGAMBE",
            "MESSONDO",
            "CAMPO",
            "NYETE",
            "ESEKA",
            "BOUMNYEBEL",
            "BOT-MAKAK"
        ];

        //On rempli les postes
        for($i=0;$i<200;$i++){
            $poste = new Besoin();
            $fonction = Fonction::find(random_int(1,Fonction::count()));
            $poste->fonction = $fonction->name;
            $poste->id_grade = random_int(1,Grade::count());
            $poste->id_feuille = $fonction->id_feuille;
            $poste->id_categorie = random_int(1,Categorie::count());
            $poste->id_user = random_int(1,User::count());
            $poste->id_update = random_int(1,User::count());
            $poste->lieu = $items[random_int(0,count($items)-1)];
            if(random_int(1,3)==1){
                $poste->id_ast = random_int(1,Ast::count());
                $poste->date = date_date_set(now(), random_int(2019,2019),random_int(1,5),random_int(1,30));
                $poste->id_ressource = random_int(1,Ressource::count());
                Ressource::find($poste->id_ressource)->update(['utilise'=>true]);
            }else{
                if(random_int(1,3)==1){
                    $poste->id_critique = random_int(1,Critique::count());
                    $poste->date = date_date_set(now(), random_int(2019,2019),random_int(1,5),random_int(1,30));
                    $poste->id_demande = random_int(1,Demande::count());
                    if($poste->id_demande==2){
                        $poste->besoin = false;
                        $poste->id_critique = 0;
                    }
                    else $poste->besoin = true;

                }
            }
            $poste->save();
        }
    }
}
