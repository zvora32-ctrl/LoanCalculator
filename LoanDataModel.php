<?php

define( 'LOAN_CALC_INI_FILE', 'loanCalc.ini' );

class LoanDataModel
{
  const NUM_PYMNTS_PER_YR = 12;
  
  const LOAN_INFO_FILE_KEY = 'loan.info.file';
  const MNTHLY_PYMNT_KEY   = 'mnthly.pymnt'  ;
  const PRNCPL_KEY         = 'prncpl'        ;
  const RATES_KEY          = 'rates'         ;
  const TERMS_KEY          = 'terms'         ;
  
  private $iniArray;
  private $rates   ;
  private $terms   ;
  
  public function __construct() 
  {
    $this->iniArray = parse_ini_file( LOAN_CALC_INI_FILE );
    
    if( ( $handle = fopen( $this->iniArray[ self::LOAN_INFO_FILE_KEY ], "r" ) ) !== FALSE ) 
    {
      if( ( $this->terms = fgetcsv( $handle ) ) !== FALSE )
      {
        $this->rates = fgetcsv( $handle );
      }
      
      fclose( $handle );
    }
  }  
  
  public function getIniArray()
  {
    return $this->iniArray;
  }
  
  public function getMnthlyPymntFctr( $rate, $term )
  {
    $rdn = $rate / 100. / self::NUM_PYMNTS_PER_YR;
    
    return $rdn / ( 1. - pow( ( 1. + $rdn ), ( -$term * self::NUM_PYMNTS_PER_YR ) ) );
  }
  
  public function getRates()
  {
    return $this->rates;
  }
  
  public function getTerms()
  {
    return $this->terms;
  }
}   
?>

