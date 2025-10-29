<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;

class CountFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'file:count 
                            {FolderName : Get Count of Files of given folder }
                            {--folder : Get Count Of Diretory of given folder}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get the number of files in a Folder ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // dd($this->options());

        $folder = $this->options()['folder'];

        $folder_name = $this->arguments()['FolderName'] ?? false;

        $dir = __DIR__.'/../../../';

        if ($folder_name) {     
            
            $dirCount = count(glob($dir . '\\' . $folder_name . '\\' . '*' ,GLOB_ONLYDIR));
            $totalCount = count(glob($dir . '\\' . $folder_name . '\\' . '*'));
            $fileCount = $totalCount - $dirCount;

            if ($folder) {                
                echo $dirCount;
            }
            else{
                echo $fileCount;
            }
        }
        else{
            echo 'Enter The valid folder Name';
        }
    }
}