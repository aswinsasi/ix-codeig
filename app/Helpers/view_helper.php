<?php
/**
 * This function is used to create Input elements for forms.
 */
if ( ! function_exists('generateFormInput'))
{    
    function generateFormInput($name, $value, $placeHolder = '', $type = '', $class = '', $id = '',$readonly = false)
    {
        $type   =   $type == ''?'text':$type;
        $class  =   $class == ''?'form-control':$class;
        $id     =   $id == ''? $name:$id;
        $formElement   =   [
            'type'          => $type,
            'name'          => $name,
            'id'            => $id,
            'value'         => $value,
            'class'         => $class,
            'placeholder'   => $placeHolder, 
        ];
        if($readonly)
            $formElement['readonly']    =   'readonly';
        return form_input($formElement);
	}     
}

if ( ! function_exists('sqlToDate'))
{    
    /**
     * sqlToDate
     * @return string
     */
    function sqlToDate($date)
    {
        if(empty($date))
            return '';
        
		$newDate = date(DATE_FORMAT, strtotime($date));  
		return $newDate;
    }   
}

if ( ! function_exists('pickerToSql'))
{    
    /**
     * sqlToDate
     * @return string
     */
    function pickerToSql($date)
    {
        if(empty($date))
            return '';
        
		$newDate = date('Y-m-d', strtotime($date));  
		return $newDate;
    }   
}

if ( ! function_exists('nth'))
{    
    /**
     * nth
     * @return date ordinal
     */
    function nth($d)
    {
        if(empty($d))
            return '';
        
        if ($d > 3 && $d < 21) return 'th';
        switch ($d % 10) {
            case 1:  return "st"; break;
            case 2:  return "nd"; break;
            case 3:  return "rd"; break;
            default: return "th"; break;
        }
		
    }   
}
