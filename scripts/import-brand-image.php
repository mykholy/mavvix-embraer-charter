<?php
// CLI only. Imports a locally generated, licensed marketing image into the repository.
if(PHP_SAPI!=='cli'||$argc!==3){fwrite(STDERR,"Usage: php scripts/import-brand-image.php /path/to/image.webp cargo-hero.webp\n");exit(1);}
$source=$argv[1];$name=$argv[2];
if(!is_file($source)||!preg_match('/^[a-z0-9-]+\.(webp|jpg|png)$/',$name)){fwrite(STDERR,"Invalid source or filename\n");exit(1);}
$info=@getimagesize($source);$types=['webp'=>'image/webp','jpg'=>'image/jpeg','png'=>'image/png'];
if(!$info||$info['mime']!==$types[pathinfo($name,PATHINFO_EXTENSION)]||$info[0]<1200||filesize($source)>5000000){fwrite(STDERR,"Image must match its extension, be >=1200px wide and <=5MB\n");exit(1);}
$dest=__DIR__.'/../apps/web/public/brand/'.$name;
if(file_exists($dest)){fwrite(STDERR,"Destination exists; refusing overwrite\n");exit(1);}
if(!copy($source,$dest)){fwrite(STDERR,"Copy failed\n");exit(1);}
echo "Imported $name: ".hash_file('sha256',$dest)."\n";
