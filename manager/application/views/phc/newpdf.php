<!doctype html>
<html class="no-js" lang="">

<head>
   <title>Atmvishwas Educational & Charitable Trust</title>
   <meta name="viewport" content="width=device-width, user-scalable=no" />
   <!-- <link href="https://fonts.googleapis.com/css2?family=Arimo&display=swap" rel="stylesheet"> -->
   <style type="text/css">
      @page {
         size: 21cm 29.7cm;
         margin: 0;
      }

      tbody {
         text-align: start;
      }

      tr td {
            font-size: 14px;
            font-weight: 500;
            padding: 0px;
            margin: 0px;
         }

         tr {
            padding: 0px;
            /* line-height: 0; */
            margin: 0px;
       
         }
     
   </style>
</head>

<body style="width: 100% ;              font-family: sans ">
   <!---Header-->

   <!-- <table style="padding: 0px; padding-top:0px; border: 0px; border-color:transparent;" width="100%" border="0"  cellspacing="0" cellpadding="0" border="0">
      <tbody>
         <tr bgcolor="#FF9933">
            <td>
               <p style="font-size: 16px;color: #fff;margin-left: 10px">Helpline No: 8296176666, 8296598888</p>
            </td>
            <td align="right">
               <p style="font-size: 16px;color: #fff;margin-right: 10px">Reg. No. Book IV <?php echo $member['employee_code']; ?>/2019-20</p>
            </td>
         </tr>
         <tr bgcolor="#fff">
            <td colspan="2">
               <table style="padding: 0px" width="100%" >
                  <tbody>
                     <tr>  
                        <?php
                        $path = 'images/cardlog.png';
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        ?>
                        <td width="15%"><img src='<?php echo $base64; ?>' width="120"></td>
                        <td width="70%">
                           <table align="center">
                              <?php
                              $path = 'images/title.png';
                              $type = pathinfo($path, PATHINFO_EXTENSION);
                              $data = file_get_contents($path);
                              $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                              ?>
                              <tr style="color: #f0ff0e">
                                 <td colspan="2" align="center"><img src="<?php echo $base64; ?>" style="max-width:500px;"></td>
                              </tr>
                              <tr>
                                 <td colspan="2" align="center" style="color: #00037f;font-size: 22px">Atmavishwas Educational & Charitable Trust (R.)</td>
                              </tr>
                              <?php
                              $path = 'images/subtitle.png';
                              $type = pathinfo($path, PATHINFO_EXTENSION);
                              $data = file_get_contents($path);
                              $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                              ?>
                              <tr style="font-size:13px">
                                 <td align="right"><img src="<?php echo $base64; ?>" style="max-width:270px;"></td>
                                 <td align="left" style="font-size:12px"> Our Small Solution To Your Problems</td>
                              </tr>
                           
                           </table>
                        </td>
                        <?php
                        $path = "images/barcode/" . $member['barcode_image'];
                        $type = pathinfo($path, PATHINFO_EXTENSION);
                        $data = file_get_contents($path);
                        $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
                        ?>
                        <td width="15%" align="left"><img class="avatar" src="<?php echo $base64; ?>" width="100"></td>
                     </tr>
                  </tbody>
               </table>
            </td>
         </tr>

         <tr bgcolor="#138808">
            <td colspan="2" align="center"><span style="color: #fff;font-weight:900;font-size: 14px;text-transform: uppercase;">S.R. Chambers, beside Chest hospital, railway station one way road, kalaburagi - 585102</span></td>
         </tr>
         <tr bgcolor="#138808">
            <td colspan="2" align="center"><span style="text-transform: uppercase;background-color: #fff;padding:5px;font-family: 'Arimo', sans-serif;font-size:14px;line-height: 16px">Public Helping card</span></td>
         </tr>
      </tbody>
   </table> -->

   <table style="padding: 0px; padding-top:0px; border: 0px; border-color:transparent;" width="100%" border="0" cellspacing="0" cellpadding="0" border="0">
      <tbody>
         <tr>
            <?php
            $path = "images/phcheader.png";
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            ?>

            <td width="100%" align="left"><img class="avatar" src="<?php echo $base64; ?>" width="100%"></td>

         </tr>
      </tbody>
   </table>

   <table style="font-size: 14px;font-weight:bold;color: #0030fa;line-height: 15px;text-transform: uppercase;padding:5px 0; text-align:start;" width="100%">
      <!-- <table bgcolor="#" style="font-size: 14px; border-color: #111" width="100%" border=""> -->
      <style>
         tr td {
            font-size: 14px;
            font-weight: 500;
            padding: 0px;
            margin: 0px;
         }

         tr {
            padding: 0px;
            /* line-height: 0; */
            margin: 0px;
         }
      </style>

      <tbody>
         <tr>
            <td width="75%">
               <table style="padding-left: 5px; text-align:left;      font-family: 'Times New Roman', Times, serif;">
                  <tbody style="text-align: left; background:rebeccapurple;       font-family: 'Times New Roman', Times, serif; ">
                     <tr align="start">
                        <?php $card = explode('-', $member['card_number']); ?>
                        <td class="cardss" width="" style="text-align: start;">CARD No </td>
                        <td>:</td>
                        <td width=""><?php echo $card[2]; ?></td>
                     </tr>
                     <tr align="start">
                        <td width="">HOLDER NAME </td>
                        <td>:</td>
                        <td width=""><?php echo $member['name']; ?></td>
                     </tr>
                     <tr align="start">
                        <td width="">AGE </td>
                        <td>:</td>
                        <td width=""><?php echo $member['age']; ?></td>
                     </tr>
                     <tr align="start">
                        <td width="">ADDRESS </td>
                        <td>:</td>
                        <td width=""><?php echo $member['address']; ?></td>
                     </tr>
                     <tr align="start">
                        <td width="">MOBILE NO. </td>
                        <td>:</td>
                        <td width=""><?php echo $member['mobile']; ?></td>
                     </tr>
                     <tr align="start">
                        <td width="">TOTAL FAMILY MEMBER'S </td>
                        <td>:</td>
                        <td width=""><?php echo $member['family_members']; ?></td>
                     </tr>
                     <tr align="start">
                        <td width="">CARD VALIDITY DATE </td>
                        <td>:</td>
                        <td width=""><?php echo date("d-M-Y", strtotime($member['date_of_expiry'])) ?></td>
                     </tr>
                     <tr align="start">
                        <td width="">RATION/ADHAAR/BIRTH NO. </td>
                        <td>:</td>
                        <td width=""><?php echo $member['adhaar_number']; ?></td>
                     </tr>
                  </tbody>
               </table>
            </td>
            <?php
            $path = "images/members/" . $member['image_url'];
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            $base64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
            ?>
            <td width="25%" align="right" style="padding-right: 15px">
               <img class="prf-pic" src="<?php echo $base64; ?>" width="100" style="border:1px solid #111;">
            </td>
         </tr>
      </tbody>
   </table>
   <style>
      table td,
      th {
         padding: 7px;
      }
   </style>

   <table style="padding: 10px;      font-family: 'Times New Roman', Times, serif;" bgcolor="" width="100%">
      <tbody>
         <tr>
            <td>
               <table bgcolor="#" style="font-size: 13px; border-color: #3f0403" width="100%" cellspacing="0" cellpadding="3" border="1">
                  <thead style="color: #3f0403">
                     <tr align="start">
                        <th>SL <br> No.</th>
                        <th>FAMILY MEMBER'S NAME</th>
                        <th>SEX</th>
                        <th>AGE</th>
                        <th>RELATIONSHIP'S</th>
                        <th>RATION CARD/ADHAR CARD/BIRTH CERTIFICATE NO</th>
                     </tr>
                  </thead>
                  <tbody>
                     <?php if (count($family) > 0) : ?>
                        <?php $i=1 foreach ($family as $key => $row) : ?>
                    		<?php
                    			if($i==11){
                                  break;
                                }
                    		?>
                           <tr>
                              <td><?php echo $i; ?></td>
                              <td><?php echo $row['family_name']; ?></td>
                              <td><?php echo $row['sex']; ?></td>
                              <td><?php echo $row['age']; ?></td>
                              <td><?php echo $row['relation']; ?></td>
                              <td><?php echo $row['adhaar']; ?></td>
                           </tr>
                        <?php $i++; endforeach; ?>
                     <?php else : ?>
                        <tr>
                           <td colspan="6">There is no family detail available.</td>
                        </tr>
                     <?php endif; ?>
                  </tbody>
               </table>
            </td>
         </tr>
      </tbody>
   </table>

</body>

</html>