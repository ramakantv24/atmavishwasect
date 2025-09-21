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
         padding: 13px;
      }

      table {
         font-size: 13px;
         font-weight: bold;
      }

      body {
         /* padding: 35px;
         padding-right: 70px; */
         /* width: 70%; */
      }

      .main {
         padding: 25px;
         /* b  ackground-color: red; */
      }

      .inner {
         border: 2px solid #000;
         border-bottom: 0px;
      }

      table {
         border-left: 0px !important;
         border-right: 0px !important;
      }
   </style>
</head>

<body style="width: 100% ; font-family: 'Arimo', sans-serif;">
   <div class="main">
      <div class="inner">



         <?php
         $path = "images/logoNew.png";
         $type = pathinfo($path, PATHINFO_EXTENSION);
         $data = file_get_contents($path);
         $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
         ?>

         <img src='<?php echo $base64; ?>' width="120" style="height: 129px;position: absolute; z-index: 2; margin-top: 41px; margin-left: 10px;">

         <?php
         $path = "images/barcode/" . $member['barcode_image'];
         $type = pathinfo($path, PATHINFO_EXTENSION);
         $data = file_get_contents($path);
         $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
         ?>

         <img class="avatar" src="<?php echo $base64; ?>" width="112" style="height: 125px; position: absolute; z-index: 2; float: right;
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
                                 <?php if (isset($member['branch_mobile'])) { ?>
                                    <p style="font-size: 18px;color: #fff;margin-left: 10px ; font-family: 'Arimo', sans-serif;"><b>Helpline No: <?php echo $member['branch_mobile']; ?></b></p>
                                 <?php } else { ?>
                                    <p style="font-size: 16px;color: #fff;margin-left: 10px; font-family: 'Arimo', sans-serif;"><b>Helpline No: 8296176666, 8296598888</b></p>
                                 <?php } ?>
                              </td>
                              <td align="right">
                                 <p style="font-size: 15px;color: #fff;margin-right: 10px; font-family: 'Arimo', sans-serif;"><b>Reg. No. Book IV 283/2019-20</b></p>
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

                                    <?php
                                    $path = "images/amt-hd.jpg";
                                    $type = pathinfo($path, PATHINFO_EXTENSION);
                                    $data = file_get_contents($path);
                                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                    ?>

                                    <tr style="color: #f0ff0e">
                                       <td colspan="2" align="center"><img src="<?php echo $base64; ?>" style="max-width:500px; width : 90%; "></td>
                                    </tr>
                                    <tr>
                                       <td colspan="2" align="center" style="color: #3a375d;font-size: 17px;">
                                          <h3>
                                             <bolder style="font-family: 'Arimo', sans-serif;">Atmavishwas Educational & Charitable Trust (R.)</bolder>
                                          </h3>
                                       </td>
                                    </tr>
                                    <?php
                                    $path = "images/amt-tx.jpg";
                                    $type = pathinfo($path, PATHINFO_EXTENSION);
                                    $data = file_get_contents($path);
                                    $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                                    ?>
                                    <tr style="color: #593239;font-size:13px">
                                       <td align="right"><img src="<?php echo $base64; ?>" style="max-width:270px; width: 92%;"></td>
                                       <td style="font-size: 12px;" align="left">&nbsp;&nbsp;<b style="">"Our Small Solution To Your Problems"</b></td>
                                    </tr>
                                 </table>
                              </td>
                              <td width="15%" align="left" style="color: white;"></td>
                           </tr>
                        </tbody>
                     </table>
                  </td>
               </tr>

               <tr style="background-color: #149b47; padding-bottom: 15px; border-bottom : 2px solid #149b47;">
                  <td colspan="2">
                     <table width="100%" style="padding-left: 10px; padding-right: 10px;">
                        <tbody>
                           <tr>
                              <td>
                           <tr>
                              <td colspan="2" align="center">
                                 <?php if (isset($member['branch_address'])) { ?>

                                    <span style="color: #fff;font-weight:bolder;font-size: 13px;text-transform: uppercase; width : 70%; display:inline-block;">&nbsp;&nbsp;<?php echo $member['branch_address']; ?></span>

                                 <?php } else { ?>

                                    <span style="color: #fff;font-weight:bolder;font-size: 12px ;text-transform: uppercase;">&nbsp;&nbsp;&nbsp;&nbsp;S.R. Chambers, beside Chest hospital, railway station one way road, kalaburagi - 585102</span>

                                 <?php } ?>
                              </td>
                           </tr>
                  </td>
               <tr>
                  <td  style="padding-top:3px;"colspan="2" align="center"><span style="color: #7a2826;text-transform: uppercase;background-color: #fff;border:2px solid #000;padding:5px; margin-bottom:55px; font-family: 'Arimo', sans-serif; font-size:1.5rem;margin-top:5px;">Public Helping card</span></td>
               </tr>

            </tbody>
         </table>
         </td>
         </tr>

         <tr>
            <td colspan="2">
               <table style="font-size: 14px;font-weight:bold;color: #000000;line-height: 15px;text-transform: uppercase; margin-top: 0px ; border: 2px solid #000;" width="100%">
                  <tbody>
                     <style>
                        .info tr {
                           /* margin-bottom: 12px; */
                           /* font-family: 'Times New Roman', Times, serif; */
                           /* background-color: red; */
                           font-weight: bold;
                        }

                        .info tr td {
                           width: fit-content !important;
                           height: 20px !important;
                           font-size: 16px;
                           font-weight: bold;
                        }
                     </style>
                     <tr>
                        <td width="100%">
                           <table style="padding-left: 6px">
                              <tbody style="color: #222; font-weight: normal;" class="info">
                                 <tr class="cartts">
                                    <?php $card = explode('-', $member['card_number']); ?>
                                    <td>CARD No. </td>
                                    <td>: </td>
                                    <td width=""> <?php echo $card[2]; ?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; AGE &nbsp; : &nbsp; <?php echo $member['age']; ?></td>
                                 </tr>


                                 <tr>
                                    <td width="70%">HOLDER NAME</td>
                                    <td style="">:</td>
                                    <td width="80%"><?php echo $member['name']; ?></td>
                                 </tr>

                                 <tr>
                                    <td width="">RATION/ADHAAR/BIRTH No</td>
                                    <td>:</td>
                                    <td width=""><?php echo $member['adhaar_number']; ?></td>
                                 </tr>

                                 <tr>
                                    <td width="">MOBILE NO.</td>
                                    <td>:</td>
                                    <td width=""><?php echo $member['mobile']; ?></td>
                                 </tr>
                                 <tr>
                                    <td width="">TOTAL FAMILY MEMBER'S</td>
                                    <td>:</td>
                                    <td width=""><?php echo $member['family_members']; ?></td>
                                 </tr>


                                 <tr>
                                    <td width="">CARD VALIDITY DATE </td>
                                    <td>:</td>
                                    <td width=""><?php echo date("d-M-Y", strtotime($member['date_of_expiry'])) ?></td>
                                 </tr>
                                 <tr>
                                    <td width="">ADDRESS</td>
                                    <td>: &nbsp;</td>
                                    <td width="85%" style="font-size: 15px;"><?php echo  str_replace(':', ' ', $member['address']); ?></td>
                                 </tr>

                              </tbody>
                           </table>
                        </td>
                        <?php
                        $path = "images/members/" . $member['image_url'];;
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        ?>
                        <td width="15%" align="right" style="padding-right: 0px">
                           <img class="prf-pic" src="<?php echo $base64; ?>" style="border:1px solid #111; width: 170px; height: 180px; border : 2px solid black; margin-top: 0px; margin-right: -100px;"><br />
                           <!-- <p style="margin-top: -2px;font-size: 11px;text-align: center;padding-top :2px; font-weight: bold; margin-right:-100px;">EMP. CODE <?php echo $member['employee_code']; ?></p> -->
                        </td>
                        <td>
                           <p style="transform: rotate(90deg); margin-left: -21%; margin-top: -10px; font-weight: bold; height: 170px; width: 122px; font-size: 14px;">&nbsp;CODE <?php echo $member['employee_code'] . ' / ' . $member['operator_code']; ?></p>
                        </td>
                     </tr>
                  </tbody>
               </table>
            </td>
         </tr>
         <tr bgcolor="#179700">

         </tr>
         </tbody>
         </table>

      </div>
      <style>
         .tableinfo thead tr td {
            padding: 3px 4px;
            font-weight: bold;
            font-size: 14px;
            border: 2px solid #000;
            border-color: #000;
            border-top: 0px solid;
         }

         .tableinfo tbody tr td {
            font-weight: bold;
            color: #000;
            font-size: 16px;
            padding: 3px;
            border: 2px solid #000;
         }
      </style>

      <div style="margin: 0px; width : 100%;">

         <table class="tableinfo" style="font-size: 17px; border: none; font-weight: bolder; margin-left: 0px; margin-right : 0px; border-color:#000; " width="100%" cellspacing="0" cellpadding="3" border="1">
            <thead style="color: #000 ;text-transform: uppercase; text-align:start; font-size : 17px;">
               <tr align="center">
                  <td style="width: 7;">SL No.</td>
                  <td style="width:36%;">FAMILY MEMBER'S NAME</td>
                  <td style="width: 7%;">SEX</td>
                  <td style="width: 7%;">AGE</td>
                  <td style="width:25%;">RELATIONSHIP'S</td>
                  <td style="width: 35%;">RATION CARD/ADHAR CARD/BIRTH CERTIFICATE NO</td>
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
                  ?>
                        <tr style="">
                           <td style=" text-align: center;"><?php echo $key + 2; ?></td>
                           <td style=" text-align: left; padding-left: 5px;"><?php echo $row['family_name']; ?></td>
                           <td style=" text-align: center;"><?php echo $row['sex']; ?></td>
                           <td style=" text-align: center;"><?php echo $row['age']; ?></td>
                           <td style=" text-align: center;"><?php echo $row['relation']; ?></td>
                           <td style=" text-align: center;"><?php echo $row['adhaar']; ?></td>
                        </tr>
                  <?php } ?>

                  <?php
                  $totalVals = count($family) + 1;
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

      </div>
   </div>
</body>

</html>