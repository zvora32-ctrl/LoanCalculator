<!DOCTYPE html>

<?php
  require_once( 'LoanDataModel.php' );
  
  $loanDataModel = new LoanDataModel();
  $iniArray      = $loanDataModel->getIniArray();
  $rates         = $loanDataModel->getRates()   ;
  $terms         = $loanDataModel->getTerms()   ;
  
  $mnthlyPymntVal = $iniArray[ LoanDataModel::MNTHLY_PYMNT_KEY ];
  $prncplVal      = $iniArray[ LoanDataModel::PRNCPL_KEY ]; 
  $ratesVal       = $iniArray[ LoanDataModel::RATES_KEY ]; 
  $termsVal       = $iniArray[ LoanDataModel::TERMS_KEY ] ; 
  
  if( array_key_exists( $prncplVal, $_POST ) )
  {
	$prncpl = $_POST[ $prncplVal ];
    $rate   = $_POST[ $ratesVal ] ;
    $term   = $_POST[ $termsVal ] ;
  }
  
  if( isset( $prncpl ) && is_numeric( $prncpl ) )
  {
    $mnthlyPymnt = $prncpl * $loanDataModel->getMnthlyPymntFctr( $rate, $term );
  }
  else
  {
    $mnthlyPymnt = ''         ;
    $prncpl      = ''         ;
    $rate        = $rates[ 0 ];
    $term        = $terms[ 0 ];
  }
?>

<html>
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Loan Calculator</title>
  </head>

  <body>
    <h1 align="center">Money Banks Loan Calculator</h1>
    <hr/><br/>
    <form name="loanCalc" action="loanCalc.php" method="post">

      <center>
        
        <input type="text" name="<?php echo $prncplVal ?>" value="<?php echo $prncpl ?>" />
        
        <select name="<?php echo $ratesVal ?>">
        <?php
          foreach( $rates as $r )
          {
        ?>
            <option value="<?php echo $r ?>"
                  
            <?php
               if( $r == $rate )
               {
            ?>   
                selected
             <?php
               }
             ?>

            ><?php echo "$r %" ?></option>
        <?php
          }
        ?>
        </select>

        <select name="<?php echo $termsVal ?>">
        <?php
          foreach( $terms as $t )
          {
        ?>
            <option value="<?php echo $t ?>"

            <?php
               if( $t == $term )
               {
            ?>
                selected
             <?php
               }
             ?>

            ><?php echo "$t years" ?></option>

        <?php
          }
        ?>
        </select>

        <input type="text" name="<?php echo $mnthlyPymntVal ?>" disabled="disabled" value="<?php echo $mnthlyPymnt ?>"/>

        <br/><br/>

        <input type="submit" value="Calculate"/>
        <input type="reset"/>

      </center>
    </form>

  </body>
</html>
