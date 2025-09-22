<?php

namespace Modules\Freak\Entities;

use Illuminate\Database\Eloquent\Model;

class hFreak extends Model
{
    protected $table = "hfreaks";

    protected $fillable = ['id_freak','id_region','id_dex','service_no','date','id_equipe','gps_cms','compteur','id_type_cms','id_fil',
        'puissance_cms','puissance','intensite','index','name_cms','name','phone','type','fraude','anomalie','x','y','foyer',
        'gps','premise_cms','id_type','id_anomalie','extension','id_action','id_user','facture','reglement','id_entreprise',
        'normal','comment','visibility','id_statut_freak','id_activity','paiment','agence','compteur_cms','bill_no','conso_cms'];
}
