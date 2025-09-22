<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Program\Entities\Four;

class importExcelFile implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $request;
    private $path;
    private $type;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($request,$path, $type="four")
    {
        $this->request = $request;
        $this->path = $path;
        $this->type = $type;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
       if($this->type === 'four') $this->saveFourFile($this->request,$this->path);
       else $this->saveCompteur($this->path);
    }

    private function saveFourFile($params,$path){
        //On charge l'excel
        try{
            $data = Excel::load($path)->get();
        }catch (\Exception $e){
            return back();
        }
        $id = Auth::id();
        $success = [];
        foreach ($data as $item) {
            if(!isset($item['bt']) || $item['bt'] == ' ') continue;
            //On vérifie si la valeur de contrat de la MT existe et s'il n'existe pas en BT
            if (isset($item['mt'])) $success[] = array_merge(['id_user' => $id, 'service_no' => "'" . $item['bt'] . "'", 'mt' => "'" . $item['mt'] . "'"], $params, ['created_at' => "'" . now()->addHour(1) . "'", 'updated_at' => "'" . now()->addHour(1) . "'"]);
            else $success[] = array_merge(['id_user' => $id, 'service_no' => "'" . $item['bt'] . "'", 'mt' => 'NULL'], $params, ['created_at' => "'" . now()->addHour(1) . "'", 'updated_at' => "'" . now()->addHour(1) . "'"]);
        }
        $loop = "";
        if(count($success)>0){
            for($i=0; $i<count($success)-1;$i++){
                $loop .= "(".implode(',',$success[$i])."), ";
            }
            $loop .= "(".implode(',',$success[count($success)-1])."); ";
            $text = "INSERT INTO fours(`id_user`,`service_no`,`mt`,`id_region`,`id_dex`,`id_program`,`id_budget`,`created_at`,`updated_at`) VALUES ".$loop;
            \DB::insert($text);
        }
        //On supprime le fichier qu'on vient de créer
        unlink($path);
    }

    private function saveCompteur($path){
        //On charge l'excel
        try{
            $data = Excel::load($path)->get();
        }catch (\Exception $e){
            return back();
        }
        $success = [];
        foreach ($data as $item) {
            if(!isset($item['bt']) || $item['bt'] == ' ') continue;
            //On vérifie si la valeur de contrat de la MT existe et s'il n'existe pas en BT
            $success[] = array_merge(['Compter' => "'" . $item['bt'] . "'"]);
        }
        $loop = "";
        if(count($success)>0){
            for($i=0; $i<count($success)-1;$i++){
                $loop .= "(".implode(',',$success[$i])."), ";
            }
            $loop .= "(".implode(',',$success[count($success)-1])."); ";
            $text = "INSERT INTO cpter_cc_labo(`Compter`) VALUES ".$loop;
            \DB::insert($text);
        }
        //On supprime le fichier qu'on vient de créer
        unlink($path);

}
}
