<!doctype html>
<html class="no-js" lang="">

<head>
   <title>Atmvishwas Educational & Charitable Trust</title>
   <meta name="viewport" content="width=device-width, user-scalable=no" />
   <link href="https://fonts.googleapis.com/css2?family=Arimo&display=swap" rel="stylesheet">
   <style type="text/css">
      * {
         margin: 0px;
         padding: 0px;
      }

      @page {
         size: 21cm 29.7cm; 
         margin: 0;
      }
   </style>
</head>

<body style="width: 100%">

   <img src='<?php echo base_url() . "images/logo-new.jpg"; ?>' width="120" style="height: 139px;position: absolute; z-index: 2; margin-top: 41px; margin-left: 10px;">

   <img class="avatar" src="<?php echo base_url() . "images/barcode/" . $member['barcode_image']; ?>" width="112" style="height: 125px; position: absolute; z-index: 2; float: right;
     margin-top: 52px; border:2px solid black;">


   <!---Header-->
   <table cellpadding="0" cellspacing="0" width="100%" border="0">
      <tbody>

         <tr style="background-color: #ed6f2d;">
            <td colspan="2">
               <table width="100%" style="padding-left: 10px; padding-right: 10px; padding-bottom: 15px; padding-top: 15px;">
                  <tbody>
                     <tr>
                        <td>
						  <?php if(isset($member['branch_mobile'])) { ?>
						       <p style="font-size: 15px;color: #fff;margin-left: 10px"><b>Helpline No: <?php echo $member['branch_mobile']; ?></b></p>
						  <?php }else{?>
                              <p style="font-size: 15px;color: #fff;margin-left: 10px"><b>Helpline No: 8296176666, 8296598888</b></p>
						  <?php } ?>
                        </td>
                        <td align="right">
                           <p style="font-size: 15px;color: #fff;margin-right: 10px"><b>Reg. No. Book IV 283/2019-20</b></p>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </td>
         </tr>

         <tr style="background-color: #ffffff;">
            <td colspan="2">
               <table width="100%" style="padding-left: 10px; padding-right: 10px;">
                  <tbody>
                     <tr>
                        <td width="15%">ab</td>
                        <td width="70%">
                           <table align="center">
                              <tr style="color: #f0ff0e">
                                 <td colspan="2" align="center"><img src="<?php echo base_url() . 'images/amt-hd.jpg'; ?>" style="max-width:500px;"></td>
                              </tr>
                              <tr>
                                 <td colspan="2" align="center" style="color: #3a375d;font-size: 20px;">
                                    <h3>
                                       <bolder style="">Atmavishwas Educational & Charitable Trust (R.)</bolder>
                                    </h3>
                                 </td>
                              </tr>
                              <tr style="color: #593239;font-size:13px">
                                 <td align="right"><img src="<?php echo base_url() . 'images/amt-tx.jpg'; ?>" style="max-width:270px;"></td>
                                 <td align="left">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<b style="font-family: fantasy;">"Our Small Solution To Your Problems"</b></td>
                              </tr>
                           </table>
                        </td>
                        <td width="15%" align="left" style="color: white;"></td>
                     </tr>
                  </tbody>
               </table>
            </td>
         </tr>

         <tr style="background-color: #149b47;">
            <td colspan="2">
               <table width="100%" style="padding-left: 10px; padding-right: 10px;">
                  <tbody>
                     <tr>
                        <td>
                     <tr>
                        <td colspan="2" align="center">
							<?php if(isset($member['branch_address'])) { ?>
							
							   <span style="color: #fff;font-weight:bolder;font-size: 11px;text-transform: uppercase;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $member['branch_address']; ?></span>
							   
							<?php }else{ ?>
							
							    <span style="color: #fff;font-weight:bolder;font-size: 11px;text-transform: uppercase;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;S.R. Chambers, beside Chest hospital, railway station one way road, kalaburagi - 585102</span>
								
							<?php } ?>
						</td>
                     </tr>
            </td>
         <tr>
            <td colspan="2" align="center"><span style="color: #7a2826;text-transform: uppercase;background-color: #fff;border:2px solid #000;padding:5px;font-family: 'Arimo', sans-serif;font-size:1.5rem;margin-top:5px;">Public Helping card</span></td>
         </tr>
         </tr>
      </tbody>
   </table>
   </td>
   </tr>

   <tr>
      <td colspan="2">
         <table style="font-size: 15px;font-weight:bold;color: #000000;line-height: 15px;text-transform: uppercase;" width="100%">
            <tbody>
               <tr>
                  <td width="85%">
                     <table style="padding-left: 15px">
                        <tbody>
                           <tr>
                              <?php $card = explode('-', $member['card_number']); ?>
                              <th width="50%" style="font-weight: bolder;">CARD No. <span style="float: right; margin-right: 5px;">:</span> </th>
                              <th width="50%"><?php echo $card[2]; ?></th>
                           </tr>
                           <tr>
                              <th width="50%">HOLDER NAME <span style="float: right; margin-right: 5px;">:</span></th>
                              <th width="50%"><?php echo $member['name']; ?></th>
                           </tr>
                           <tr>
                              <th width="50%">AGE <span style="float: right; margin-right: 5px;">:</span></th>
                              <th width="50%"><?php echo $member['age']; ?></th>
                           </tr>
                           <tr>
                              <th width="50%">ADDRESS <span style="float: right; margin-right: 5px;">:</span></th>
                              <th width="50%"><?php echo  str_replace(':', ' ', $member['address']);
                                                ?></th>
                           </tr>
                           <tr>
                              <th width="50%">MOBILE NO. <span style="float: right; margin-right: 5px;">:</span></th>
                              <th width="50%"><?php echo $member['mobile']; ?></th>
                           </tr>
                           <tr>
                              <th width="50%">TOTAL FAMILY MEMBER'S <span style="float: right; margin-right: 5px;">:</span></th>
                              <th width="50%"><?php echo $member['family_members']; ?></th>
                           </tr>
                           <tr>
                              <th width="50%">CARD VALIDITY DATE <span style="float: right; margin-right: 5px;">:</span> </th>
                              <th width="50%"><?php echo date("d-M-Y", strtotime($member['date_of_expiry'])) ?></th>
                           </tr>
                           <tr>
                              <th width="50%">RATION/ADHAAR/BIRTH NO. <span style="float: right; margin-right: 5px;">:</span></th>
                              <th width="50%"><?php echo $member['adhaar_number']; ?></th>
                           </tr>
                        </tbody>
                     </table>
                  </td>
                  <td width="25%" align="right" style="padding-right: 10px">
                     <img class="prf-pic" src="<?php echo base_url() . "images/members/" . $member['image_url']; ?>" style="border:1px solid #111; width: 110px; height: 130px; border : 2px solid black; margin-top: 10px; margin-right: -50px;"><br />
                     <!-- <p style="margin-top: -2px;font-size: 11px;text-align: center;padding-top :2px; font-weight: bold; margin-right:-100px;">EMP. CODE <?php echo $member['employee_code']; ?></p> -->
                  </td>
                  <td>
                     <p style="transform: rotate(90deg); margin-left: -120%; font-weight: bold; height: 120px; width: 120px;font-size: 11px;">&nbsp;&nbsp;&nbsp;CODE <?php echo $member['employee_code'] . ' / ' . $member['operator_code']; ?></p>
                  </td>
               </tr>
            </tbody>
         </table>
      </td>
   </tr>
   <tr bgcolor="#179700">
      <table style="padding: 10px; margin-top:-10px;" width="100%">
         <tbody>
            <tr>
               <td>
                  <table style="font-size: 15px; border: 2px solid #000000; font-weight: bolder;" width="100%" cellspacing="0" cellpadding="3" border="1">
                     <thead style="color: #ed1f23;text-transform: uppercase;">
                        <tr align="center">
                           <th>SL No.</th>
                           <th>FAMILY MEMBER'S NAME</th>
                           <th>SEX</th>
                           <th>AGE</th>
                           <th>RELATIONSHIP'S</th>
                           <th>RATION CARD/ADHAR CARD/BIRTH CERTIFICATE NO</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php if (count($family) > 0) { ?>
                           <?php
                           $total = sizeof($family);
                           $num1 = 9;
                           $num2 = $total;
                           $total_row = $num1 - $num2;

                           foreach ($family as $key => $row) {
                              if ($row['relation'] != 'CARD HOLDER') {
                           ?>
                                 <tr style="color: black">
                                    <td style="color:black; text-align: center;"><?php echo $key + 1; ?></td>
                                    <td style="color:black; text-align: left; padding-left: 5px;"><?php echo $row['family_name']; ?></td>
                                    <td style="color:black; text-align: center;"><?php echo $row['sex']; ?></td>
                                    <td style="color:black; text-align: center;"><?php echo $row['age']; ?></td>
                                    <td style="color:black; text-align: center;"><?php echo $row['relation']; ?></td>
                                    <td style="color:black; text-align: center;"><?php echo $row['adhaar']; ?></td>
                                 </tr>
                           <?php
                              }
                           } ?>

                           <?php
                           $totalVals = count($family);
                           $totalArray = array('1', '2', '3', '4', '5', '6', '7', '8', '9', '10');
                           for ($i = $totalVals; $i <= sizeof($totalArray) - 1; $i++) { ?>

                              <tr>
                                 <td style="color:black; text-align: center;"><?php echo $i + 1; ?></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                                 <td></td>
                              </tr>

                           <?php  } ?>


                        <?php } else { ?>
                           <tr>
                              <td colspan="6">There is no family detail available.</td>
                           </tr>
                        <?php } ?>



                     </tbody>
                  </table>
               </td>
            </tr>
         </tbody>
      </table>
   </tr>
   </tbody>
   </table>

</body>

</html>