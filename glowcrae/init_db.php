<?php $db=new PDO('sqlite:data/glowcrae.sqlite'); $sql=file_get_contents('sql/schema.sql'); $db->exec($sql); echo 'Database created successfully!'; ?>
