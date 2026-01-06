!DOCTYPE html>

<?php
  require_once( 'FxDataModel.php' );

define('FX_CALC_INI_FILE', 'fxCalc.ini');

class FxDataModel
{
    const DST_AMT_KEY = 'dst.amt';
    const DST_CUCY_KEY = 'dst.cucy';
    const FX_RATES_FILE_KEY = 'fxRates.csv';
    const SRC_AMT_KEY = 'srcAmt';
    const SRC_CUCY_KEY = 'srcCucy';

    private $iniArray;
    private $CurrencyCodes;
    private $fxRates;

    public function __construct()
    {
        $this->iniArray = parse_ini_file(FX_CALC_INI_FILE);

        if (($handle = fopen($this->iniArray[self::FX_RATES_FILE_KEY], "r")) !== FALSE) {
            if (($this->terms = fgetcsv($handle)) !== FALSE) {
                $this->rates = fgetcsv($handle);
            }

            fclose($handle);
        }
    }

    public function getIniArray()
    {
        return $this->iniArray;
    }

    public function getRates()
    {
        return $this->rates;
    }
}

?>
