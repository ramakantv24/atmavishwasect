<!doctype html>
<html class="no-js" lang="">
   <head>
      <title>Atmvishwas Educational & Charitable Trust</title>
      <meta name="viewport" content="width=device-width, user-scalable=no" />
      <link href="https://fonts.googleapis.com/css2?family=Arimo&display=swap" rel="stylesheet"> 
      <style type="text/css">
         @page {
            size: 21cm 29.7cm;
        margin: 0;
        font-family: sans-serif;
      }
      body{
         font-family: Helvetica;
      }
      </style>
   </head>
   <body style="width: 100% ;       font-family: Helvetica;">
      <!---Header-->   
      <table cellpadding="0" cellspacing="0" width="100%" border="0">
         <tbody>
            <tr bgcolor="#e23600" >
               <td>
                   <p style="font-size: 12px;color: #fff;margin-left: 10px">Helpline No: 8296176666, 8296598888</p>
               </td>
               <td align="right"><p style="font-size: 12px;color: #fff;margin-right: 10px">Reg. No. Book IV <?php echo $member['employee_code']; ?>/2019-20</p></td>
            </tr>
            <tr bgcolor="#e23600">
               <td colspan="2">
                  <table style="padding: 10px" width="100%">
                     <tbody>
                        <tr>
                           <td width="15%"><img src='<?php echo base_url() . "images/cardlog.png"; ?>' width="120"></td>
                           <td width="70%">
                              <table align="center">
                                 <tr style="color: #f0ff0e">
                                    <td colspan="2" align="center"><img src="<?php echo base_url() . 'images/title.png'; ?>" style="max-width:500px;"></td>
                                 </tr>
                                 <tr >
                                    <td colspan="2" align="center" style="color: #00037f;font-size: 20px">Atmavishwas Educational & Charitable Trust (R.)</td>
                                 </tr>
                                 <tr style="color: #ffff01;font-size:12px" >
                                    <td align="right"><img src="<?php echo base_url() . 'images/subtitle.png'; ?>" style="max-width:270px;"></td>
                                    <td align="left"> Our Small Solution To Your Problems</td>
                                 </tr>
                                 <tr><td colspan="2" align="center"><span style="color: #fff;font-weight:900;font-size: 10px;text-transform: uppercase;">S.R. Chambers, beside Chest hospital, railway station one way road, kalaburagi - 585102</span></td></tr>
                                 <tr><td colspan="2" align="center"><span style="color: #7a2826;text-transform: uppercase;background-color: #fff;padding:5px;font-family: 'Arimo', sans-serif;font-size:14px;line-height: 16px">Public Helping card</span></td></tr>
                              </table>
                           </td>
                           <td width="15%" align="left"><img class="avatar" src="<?php echo base_url() . "images/barcode/" . $member['barcode_image']; ?>" width="100"></td>
                        </tr>
                     </tbody>
                  </table>
               </td>
            </tr>
            <tr>
               <td colspan="2">
                  <table style="font-size: 13px;font-weight:bold;color: #0030fa;line-height: 15px;text-transform: uppercase;padding:5px 0" width="100%">
                  <tbody>
                     <tr>
                        <td width="75%">
                           <table style="padding-left: 15px">
                              <tbody>
                                 <tr>
                                    <?php $card = explode('-',$member['card_number']); ?>
                                    <th width="50%" style="    font-family: Helvetica;">CARD No. </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo $card[2]; ?></th>
                                 </tr>
                                 <tr>
                                    <th width="50%">HOLDER NAME </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo $member['name']; ?></th>
                                 </tr>
                                 <tr>
                                    <th width="50%">AGE </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo $member['age']; ?></th>
                                 </tr>
                                 <tr>
                                    <th width="50%">ADDRESS </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo $member['address']; ?></th>
                                 </tr>
                                 <tr>
                                    <th width="50%">MOBILE NO. </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo $member['mobile']; ?></th>
                                 </tr>
                                 <tr>
                                    <th width="50%">TOTAL FAMILY MEMBER'S </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo $member['family_members']; ?></th>
                                 </tr>
                                 <tr>
                                    <th width="50%">CARD VALIDITY DATE </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo date("d-M-Y", strtotime($member['date_of_expiry'])) ?></th>
                                 </tr>
                                 <tr>
                                    <th width="50%">RATION/ADHAAR/BIRTH NO. </th>
                                    <th width="50%">:&nbsp;&nbsp;&nbsp;<?php echo $member['adhaar_number']; ?></th>
                                 </tr>
                              </tbody>
                           </table>
                        </td>
                        <td width="25%" align="right" style="padding-right: 15px">
                           <img class="prf-pic" src="<?php echo base_url() . "images/members/" . $member['image_url']; ?>" width="100" style="border:1px solid #111;">
                        </td>
                     </tr>
                  </tbody>
               </table>
               </td>
            </tr>
            <tr bgcolor="#179700">
               <table style="padding: 10px;" bgcolor="#179700" width="100%">
                  <tbody>
                     <tr>
                        <td>
                           <table bgcolor="#179700" style="font-size: 12px; border-color: #fafd00" width="100%" cellspacing="0" cellpadding="3" border="1">
                              <thead style="color: #fafd00">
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
                                 <?php if(count($family) > 0) : ?>
                                    <?php foreach($family as $key => $row) : ?>
                                    <tr style="color: #fff">
                                       <td><?php echo $key+1; ?></td>
                                       <td><?php echo $row['family_name']; ?></td>
                                       <td><?php echo $row['sex']; ?></td>
                                       <td><?php echo $row['age']; ?></td>
                                       <td><?php echo $row['relation']; ?></td>
                                       <td><?php echo $row['adhaar']; ?></td>
                                    </tr> 
                                    <?php endforeach; ?> 
                                 <?php else: ?>  
                                    <tr><td colspan="6">There is no family detail available.</td></tr>   
                                 <?php endif; ?>      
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