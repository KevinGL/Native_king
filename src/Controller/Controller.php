<?php

namespace Controller
{
    class Controller
    {
        public function render_view(string $template_name, array $params = [])
        {
            $file = fopen('../templates/' . $template_name, 'r');

            $content = '';
            
            if(!$file)
            {
                return 'PAGE INTROUVABLE';
            }

            while(1)
            {
                $line = fgets($file);
                if(!$line)
                {
                    break;
                }

                $content .= $line;
            }

            fclose($file);

            foreach($params as $key => $value)
            {
                $content = preg_replace("/@$key/", $value, $content);
            }
        
            return $content;
        }
    }
}