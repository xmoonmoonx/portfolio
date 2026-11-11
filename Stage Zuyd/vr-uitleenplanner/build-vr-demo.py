"""Portfolioadaptatie met uitsluitend fictieve gegevens. Zie README.md."""
from __future__ import annotations
from datetime import datetime
from pathlib import Path
from openpyxl import Workbook
from openpyxl.formatting.rule import CellIsRule, FormulaRule
from openpyxl.styles import Alignment, Font, PatternFill
from openpyxl.utils import get_column_letter
from openpyxl.workbook.defined_name import DefinedName
from openpyxl.worksheet.datavalidation import DataValidation
from openpyxl.worksheet.table import Table, TableStyleInfo
DT_FMT = 'dd-mm-yyyy hh:mm'
D_FMT = 'dd-mm-yyyy'
HEADER_FILL = PatternFill('solid', fgColor='1F4E78', bgColor='1F4E78')
SUBHEADER_FILL = PatternFill('solid', fgColor='D9EAF7', bgColor='D9EAF7')
LIGHT_GREEN = PatternFill('solid', fgColor='E2F0D9', bgColor='E2F0D9')
LIGHT_RED = PatternFill('solid', fgColor='FCE4D6', bgColor='FCE4D6')
LIGHT_YELLOW = PatternFill('solid', fgColor='FFF2CC', bgColor='FFF2CC')
LIGHT_GRAY = PatternFill('solid', fgColor='E7E6E6', bgColor='E7E6E6')
ALARM_FILL = PatternFill('solid', fgColor='C00000', bgColor='C00000')
WHITE_BOLD = Font(color='FFFFFF', bold=True)
BOLD = Font(bold=True)
ADVICE_FORMULA = """=LET(
  app; B3;
  v0; IF(B4=""; NOW(); B4);
  t0; IF(B5=""; IF(B4=""; v0; B4+1); B5);
  vanaf; MIN(v0; t0);
  tot; MAX(v0; t0);
  codes; tblHeadsets[headset-code];
  model; tblHeadsets[model];
  mdm; tblHeadsets[mdm-status];
  status; tblHeadsets[status];
  straf; tblHeadsets[uitleenvolgorde];
  kolom; MATCH(app; tblInstallaties[#Headers]; 0);
  aanwezig; IFERROR(XLOOKUP(codes; tblInstallaties[headset-code]; INDEX(tblInstallaties; 0; kolom)); "nee");
  conflict; COUNTIFS(tblReserveringen[headset-code]; codes; tblReserveringen[status]; "gereserveerd"; tblReserveringen[startdatum-tijd]; "<"&tot; tblReserveringen[einddatum-tijd]; ">"&vanaf)
          + COUNTIFS(tblReserveringen[headset-code]; codes; tblReserveringen[status]; "uitgeleend"; tblReserveringen[startdatum-tijd]; "<"&tot; tblReserveringen[einddatum-tijd]; ">"&vanaf);
  geschikt; (aanwezig="ja")*(status="beschikbaar")*(mdm<>"planning-negeren")*(conflict=0);
  tabel; HSTACK(codes; model; mdm; status; aanwezig; straf);
  gefilterd; FILTER(tabel; geschikt; "Geen geschikte headset voor deze software en dit tijdvak");
  sleutel; FILTER(straf; geschikt; 0);
  SORTBY(gefilterd; sleutel; 1)
)"""
WARNING_FORMULA = """=LET(
  app; B3;
  meenemen; IFERROR(XLOOKUP(app; tblSoftware[software]; tblSoftware[advies-meenemen]); "nee");
  v0; IF(B4=""; NOW(); B4);
  t0; IF(B5=""; IF(B4=""; v0; B4+1); B5);
  vanaf; MIN(v0; t0);
  tot; MAX(v0; t0);
  codes; tblHeadsets[headset-code];
  kolom; MATCH(app; tblInstallaties[#Headers]; 0);
  aanwezig; IFERROR(XLOOKUP(codes; tblInstallaties[headset-code]; INDEX(tblInstallaties; 0; kolom)); "nee");
  status; tblHeadsets[status];
  mdm; tblHeadsets[mdm-status];
  conflict; COUNTIFS(tblReserveringen[headset-code]; codes; tblReserveringen[status]; "gereserveerd"; tblReserveringen[startdatum-tijd]; "<"&tot; tblReserveringen[einddatum-tijd]; ">"&vanaf)
          + COUNTIFS(tblReserveringen[headset-code]; codes; tblReserveringen[status]; "uitgeleend"; tblReserveringen[startdatum-tijd]; "<"&tot; tblReserveringen[einddatum-tijd]; ">"&vanaf);
  bruikbaar; SUMPRODUCT((aanwezig="ja")*(status="beschikbaar")*(mdm<>"planning-negeren")*(conflict=0));
  IF(AND(meenemen="ja"; bruikbaar=1); "Let op: dit is de laatste beschikbare headset met deze software in dit tijdvak."; "")
)"""
OVERZICHT_FORMULA = """=VSTACK(HSTACK("software"; TRANSPOSE(tblInstallaties[headset-code]));HSTACK(TRANSPOSE(DROP(tblInstallaties[#Headers]; 0; 1)); TRANSPOSE(DROP(tblInstallaties; 0; 1))))"""

def setup(ws, freeze='A2'):
    ws.freeze_panes = freeze
    ws.sheet_view.showGridLines = False

def style_header_row(ws, row, last_col):
    for col in range(1, last_col + 1):
        c = ws.cell(row, col)
        c.fill = HEADER_FILL
        c.font = WHITE_BOLD
        c.alignment = Alignment(horizontal='center', vertical='center', wrap_text=True)

def add_table(ws, ref, name):
    t = Table(displayName=name, ref=ref)
    t.tableStyleInfo = TableStyleInfo(name='TableStyleMedium2', showRowStripes=True)
    ws.add_table(t)

def set_widths(ws, widths):
    for col, w in widths.items():
        ws.column_dimensions[col].width = w

def dv_list(ws, cells, formula):
    dv = DataValidation(type='list', formula1=formula, allow_blank=True)
    dv.errorStyle = 'stop'
    dv.showErrorMessage = True
    dv.errorTitle = 'Ongeldige waarde'
    dv.error = 'Gebruik een waarde uit de dropdownlijst.'
    dv.showInputMessage = True
    dv.promptTitle = 'Kies uit de lijst'
    dv.prompt = 'Kies uit de lijst. Zelf typen kan ook, als de waarde exact overeenkomt.'
    ws.add_data_validation(dv)
    dv.add(cells)

def dv_whole(ws, cells):
    dv = DataValidation(type='whole', operator='greaterThanOrEqual', formula1='0', allow_blank=True)
    dv.errorStyle = 'stop'
    dv.showErrorMessage = True
    dv.errorTitle = 'Ongeldig getal'
    dv.error = 'Gebruik een geheel getal van 0 of hoger.'
    ws.add_data_validation(dv)
    dv.add(cells)

def dv_datetime(ws, cells):
    first = cells.split(':')[0]
    dv = DataValidation(type='custom', formula1=f'OR({first}="",ISNUMBER({first}))', allow_blank=True)
    dv.errorStyle = 'stop'
    dv.showErrorMessage = True
    dv.errorTitle = 'Ongeldige datum/tijd'
    dv.error = 'Voer een datum met tijd in die Excel herkent.'
    ws.add_data_validation(dv)
    dv.add(cells)

def cf_status(ws, cells):
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"in-mdm"'], fill=LIGHT_GREEN))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"buiten-mdm"'], fill=LIGHT_RED))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"onzeker"'], fill=LIGHT_YELLOW))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"planning-negeren"'], fill=LIGHT_GRAY))

def cf_headset_status(ws, cells):
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"beschikbaar"'], fill=LIGHT_GREEN))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"controleren"'], fill=LIGHT_RED))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"niet-uitleenbaar"'], fill=LIGHT_RED))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"uitgeleend"'], fill=LIGHT_YELLOW))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"updaten"'], fill=LIGHT_YELLOW))

def cf_res_status(ws, cells):
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"gereserveerd"'], fill=LIGHT_RED))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"uitgeleend"'], fill=LIGHT_RED))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"terug"'], fill=LIGHT_GRAY))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"geannuleerd"'], fill=LIGHT_GRAY))

def cf_yes_no(ws, cells):
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"ja"'], fill=LIGHT_GREEN))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"nee"'], fill=LIGHT_RED))
    ws.conditional_formatting.add(cells, CellIsRule(operator='equal', formula=['"onzeker"'], fill=LIGHT_YELLOW))

def build_headsets(ws):
    headers = ['headset-code', 'model', 'mdm-status', 'status', 'nu-in-gebruik', 'opmerking', 'uitleenvolgorde', 'laatst-gecontroleerd']
    ws.append(headers)
    for h in HEADSETS:
        ws.append([h[0], h[1], h[2], h[3], '', h[5], h[4], ''])
    last = len(HEADSETS) + 1
    end = 60
    add_table(ws, f'A1:H{end}', 'tblHeadsets')
    style_header_row(ws, 1, 8)
    dv_list(ws, f'C2:C{end}', '"in-mdm,buiten-mdm,onzeker,planning-negeren"')
    dv_list(ws, f'D2:D{end}', '"beschikbaar,uitgeleend,updaten,controleren,niet-uitleenbaar"')
    dv_whole(ws, f'G2:G{end}')
    dv_datetime(ws, f'H2:H{end}')
    for r in range(2, end + 1):
        ws.cell(r, 8).number_format = D_FMT
        ws.cell(r, 5).value = f'=IF(A{r}="","",IF(COUNTIFS(tblReserveringen[headset-code],A{r},tblReserveringen[status],"gereserveerd",tblReserveringen[startdatum-tijd],"<"&NOW(),tblReserveringen[einddatum-tijd],">"&NOW())+COUNTIFS(tblReserveringen[headset-code],A{r},tblReserveringen[status],"uitgeleend",tblReserveringen[startdatum-tijd],"<"&NOW(),tblReserveringen[einddatum-tijd],">"&NOW())>0,"ja",""))'
    cf_status(ws, f'C2:C{end}')
    cf_headset_status(ws, f'D2:D{end}')
    ws.conditional_formatting.add(f'E2:E{end}', CellIsRule(operator='equal', formula=['"ja"'], fill=LIGHT_YELLOW))
    set_widths(ws, {'A': 16, 'B': 13, 'C': 16, 'D': 18, 'E': 14, 'F': 48, 'G': 16, 'H': 18})
    ws['J1'] = 'Controle: Installaties'
    ws['J1'].font = BOLD
    ws.merge_cells('J1:N1')
    ws['J2'] = '=IF(OR(SUMPRODUCT((tblHeadsets[headset-code]<>"")*ISNA(MATCH(tblHeadsets[headset-code],tblInstallaties[headset-code],0)))>0,SUMPRODUCT((tblInstallaties[headset-code]<>"")*ISNA(MATCH(tblInstallaties[headset-code],tblHeadsets[headset-code],0)))>0),"FOUT: Headsets en Installaties hebben niet dezelfde headset-codes. Voeg de headset op beide tabbladen toe.","ok")'
    ws['J2'].alignment = Alignment(wrap_text=True, vertical='center')
    ws.merge_cells('J2:N2')
    ws.conditional_formatting.add('J2', FormulaRule(formula=['LEFT($J$2,4)="FOUT"'], fill=ALARM_FILL, font=Font(color='FFFFFF', bold=True)))
    ws.conditional_formatting.add('J2', FormulaRule(formula=['$J$2="ok"'], fill=LIGHT_GREEN))
    for col in 'JKLMN':
        ws.column_dimensions[col].width = 18

def build_installaties(ws):
    last_col = get_column_letter(1 + len(APPS))
    ws.append(['headset-code', *APPS])
    for h in HEADSETS:
        code = h[0]
        if code in UNKNOWN_INSTALL:
            ws.append([code, *['onzeker'] * len(APPS)])
            continue
        inst = set(INSTALLED.get(code, []))
        ws.append([code, *['ja' if a in inst else 'nee' for a in APPS]])
    last = len(HEADSETS) + 1
    add_table(ws, f'A1:{last_col}{last}', 'tblInstallaties')
    style_header_row(ws, 1, 1 + len(APPS))
    AREA = 'B2:AZ60'
    dv_list(ws, AREA, '"ja,nee,onzeker"')
    cf_yes_no(ws, AREA)
    widths = {'A': 16}
    for i, a in enumerate(APPS, start=2):
        widths[get_column_letter(i)] = min(max(len(a) + 2, 12), 26)
    set_widths(ws, widths)
    for row in ws.iter_rows(min_row=2, max_row=60, min_col=2, max_col=52):
        for c in row:
            c.alignment = Alignment(horizontal='center', vertical='center')
    ws.freeze_panes = 'B2'

def build_software(ws):
    ws.append(['software', 'advies-meenemen', 'categorie', 'opmerking'])
    for s in SOFTWARE:
        ws.append(list(s))
    last = len(SOFTWARE) + 1
    end = 80
    add_table(ws, f'A1:D{end}', 'tblSoftware')
    style_header_row(ws, 1, 4)
    dv_list(ws, f'B2:B{end}', '"ja,nee"')
    cf_yes_no(ws, f'B2:B{end}')
    set_widths(ws, {'A': 32, 'B': 18, 'C': 18, 'D': 66})
    for r in range(2, end + 1):
        ws.cell(r, 4).alignment = Alignment(wrap_text=True, vertical='top')
    ws['G1'] = 'Spellingcontrole'
    ws['G1'].font = BOLD
    ws['G2'] = 'Wordt rood als een appnaam afwijkt van de kolomnaam op Installaties.'
    ws['G2'].font = Font(italic=True, color='808080')
    ws['G2'].alignment = Alignment(wrap_text=True, vertical='center')
    ws.merge_cells('G2:K2')
    ws['G3'] = '=IF(SUMPRODUCT((tblSoftware[software]<>"")*ISNA(MATCH(tblSoftware[software],tblInstallaties[#Headers],0)))>0,"FOUT: een app hier heeft geen exact gelijke kolomkop op Installaties. Controleer de spelling.","ok")'
    ws['G3'].alignment = Alignment(wrap_text=True, vertical='center')
    ws.merge_cells('G3:K3')
    ws.conditional_formatting.add('G3', FormulaRule(formula=['LEFT($G$3,4)="FOUT"'], fill=ALARM_FILL, font=Font(color='FFFFFF', bold=True)))
    ws.conditional_formatting.add('G3', FormulaRule(formula=['$G$3="ok"'], fill=LIGHT_GREEN))
    for col in 'GHIJK':
        ws.column_dimensions[col].width = 20

def build_reserveringen(ws):
    headers = ['reservering-id', 'headset-code', 'startdatum-tijd', 'einddatum-tijd', 'gebruiker', 'medewerker', 'status', 'opmerking', 'dubbel?']
    ws['A1'] = 'Reserveringen'
    ws['A1'].font = Font(bold=True, size=14, color='1F4E78')
    ws['A2'] = 'Voeg elke reservering op een aparte lege regel toe. De voorbereide tabel loopt tot rij 204.'
    ws['A2'].fill = LIGHT_YELLOW
    ws['A2'].font = BOLD
    ws['A2'].alignment = Alignment(wrap_text=True, vertical='top')
    ws.merge_cells('A2:I2')
    ws.append([])
    ws.append(headers)
    seed = 10
    test_res = TEST_RESERVATIONS if SEED_TEST_RESERVATIONS else []
    for i in range(1, seed + 1):
        if i <= len(test_res):
            ws.append(list(test_res[i - 1]))
        else:
            ws.append([f'RES-{i:03d}', '', '', '', '', '', '', ''])
    last = 4 + seed
    end = 204
    add_table(ws, f'A4:I{end}', 'tblReserveringen')
    style_header_row(ws, 4, 9)
    dv_list(ws, f'B5:B{end}', 'HeadsetLijst')
    dv_list(ws, f'G5:G{end}', '"gereserveerd,uitgeleend,terug,geannuleerd"')
    dv_datetime(ws, f'C5:C{end}')
    dv_eind = DataValidation(type='custom', formula1='OR(D5="",C5="",AND(ISNUMBER(D5),D5>C5))', allow_blank=True)
    dv_eind.errorStyle = 'stop'
    dv_eind.showErrorMessage = True
    dv_eind.errorTitle = 'Einddatum klopt niet'
    dv_eind.error = 'Voer een einddatum met tijd in die na de start ligt.'
    ws.add_data_validation(dv_eind)
    dv_eind.add(f'D5:D{end}')
    for r in range(5, end + 1):
        ws.cell(r, 3).number_format = DT_FMT
        ws.cell(r, 4).number_format = DT_FMT
        ws.cell(r, 9).value = f'=IF(B{r}="","",IF(AND(OR(G{r}="gereserveerd",G{r}="uitgeleend"),COUNTIFS(tblReserveringen[headset-code],B{r},tblReserveringen[status],"gereserveerd",tblReserveringen[startdatum-tijd],"<"&D{r},tblReserveringen[einddatum-tijd],">"&C{r})+COUNTIFS(tblReserveringen[headset-code],B{r},tblReserveringen[status],"uitgeleend",tblReserveringen[startdatum-tijd],"<"&D{r},tblReserveringen[einddatum-tijd],">"&C{r})>1),"DUBBELE BOEKING",""))'
    cf_res_status(ws, f'G5:G{end}')
    ws.conditional_formatting.add(f'I5:I{end}', CellIsRule(operator='equal', formula=['"DUBBELE BOEKING"'], fill=ALARM_FILL, font=Font(color='FFFFFF', bold=True)))
    set_widths(ws, {'A': 16, 'B': 16, 'C': 20, 'D': 20, 'E': 24, 'F': 20, 'G': 16, 'H': 44, 'I': 18})
    ws.freeze_panes = 'A5'

def build_log(ws):
    ws.append(['datum', 'headset-code', 'wijziging', 'door', 'opmerking'])
    seed = 12
    for _ in range(seed):
        ws.append(['', '', '', '', ''])
    last = seed + 1
    end = 100
    add_table(ws, f'A1:E{end}', 'tblLog')
    style_header_row(ws, 1, 5)
    dv_list(ws, f'B2:B{end}', 'HeadsetLijst')
    dv_list(ws, f'C2:C{end}', '"mdm-in,mdm-uit,status,software,reparatie,overig"')
    dv_datetime(ws, f'A2:A{end}')
    for r in range(2, end + 1):
        ws.cell(r, 1).number_format = D_FMT
    set_widths(ws, {'A': 14, 'B': 16, 'C': 18, 'D': 18, 'E': 56})

# FICTIEVE CONFIGURATIE: geen inventaris- of accountgegevens uit de stage.
import argparse
import re
from datetime import timedelta
from io import BytesIO
from zipfile import ZipFile, ZIP_DEFLATED
from openpyxl.worksheet.formula import ArrayFormula
from openpyxl.styles import Protection

DEMO_DATE = '2026-11-16'
SUITE = 'Interne VR-suite'
SOFTWARE = [
    (SUITE, 'ja', SUITE, 'Houd de installatie van de suite en die van elke module apart bij.'),
    (SUITE+' - Kennismaking', 'ja', SUITE, ''),
    (SUITE+' - Samenwerken', 'ja', SUITE, ''),
    (SUITE+' - Besluitvorming', 'ja', SUITE, 'In het beginnende tijdvak beschikbaar op één headset.'),
    ('Bewegingslab Demo', 'ja', 'Losse toepassing', ''),
    ('Atelier Demo', 'nee', 'Losse toepassing', 'Geen waarschuwing wanneer nog maar één headset beschikbaar is.'),
    ('Ruimtereis Demo', 'ja', 'Losse toepassing', 'Op DEMO-09 is nog niet gecontroleerd of deze app is geïnstalleerd.'),
]
SOFTWARE += [('Interne VR-suite - Observeren', 'ja', 'Interne VR-suite', ''), ('Interne VR-suite - Routeplanning', 'ja', 'Interne VR-suite', ''), ('Interne VR-suite - Reflecteren', 'ja', 'Interne VR-suite', ''), ('Vormstudio Demo', 'ja', 'Losse toepassing', ''), ('Kleuratelier Demo', 'ja', 'Losse toepassing', ''), ('Presentatielab Demo', 'ja', 'Losse toepassing', ''), ('Puzzelpad Demo', 'ja', 'Losse toepassing', ''), ('Balansplein Demo', 'ja', 'Losse toepassing', ''), ('Rusttuin Demo', 'ja', 'Losse toepassing', ''), ('Hoogtepad Demo', 'ja', 'Losse toepassing', ''), ('Handenlab Demo', 'ja', 'Losse toepassing', ''), ('Bouwplaats Demo', 'ja', 'Losse toepassing', ''), ('Taalplein Demo', 'ja', 'Losse toepassing', ''), ('Oceaanreis Demo', 'nee', 'Losse toepassing', ''), ('Museumroute Demo', 'nee', 'Losse toepassing', ''), ('Klankkamer Demo', 'nee', 'Losse toepassing', ''), ('Sterrenspeurtocht Demo', 'nee', 'Losse toepassing', ''), ('Boswandeling Demo', 'nee', 'Losse toepassing', ''), ('Robotwerkplaats Demo', 'nee', 'Losse toepassing', ''), ('Ritmespel Demo', 'nee', 'Losse toepassing', ''), ('Magneetlab Demo', 'nee', 'Losse toepassing', ''), ('Tekenruimte Demo', 'nee', 'Losse toepassing', ''), ('Virtuele Markt Demo', 'nee', 'Losse toepassing', ''), ('Fotostudio Demo', 'nee', 'Losse toepassing', '')]
APPS = [s[0] for s in SOFTWARE]
HEADSETS = [('DEMO-01', 'Quest 2', 'buiten-mdm', 'beschikbaar', 40, ''), ('DEMO-02', 'Quest 2', 'buiten-mdm', 'beschikbaar', 40, 'Twee reserveringen overlappen elkaar.'), ('DEMO-03', 'Quest 2', 'buiten-mdm', 'beschikbaar', 40, 'Teruggebracht; de eerdere reservering blokkeert de uitleen niet.'), ('DEMO-04', 'Quest 2', 'buiten-mdm', 'beschikbaar', 40, 'Reservering geannuleerd; het toestel is weer beschikbaar.'), ('DEMO-05', 'Quest 3S', 'buiten-mdm', 'beschikbaar', 100, 'Gereserveerd van 14:00 tot 16:00 op de demodatum.'), ('DEMO-06', 'Quest 2', 'onzeker', 'updaten', 60, 'Niet beschikbaar tijdens het bijwerken van de software.'), ('DEMO-07', 'Quest 2', 'planning-negeren', 'beschikbaar', 60, 'Door planning-negeren niet opgenomen in het uitleenadvies.'), ('DEMO-08', 'Quest 2', 'buiten-mdm', 'niet-uitleenbaar', 300, 'Alleen voor gebruik ter plaatse; niet voor uitleen.'), ('DEMO-09', 'Quest 2', 'onzeker', 'niet-uitleenbaar', 60, 'Nog niet gecontroleerd welke software is geïnstalleerd.'), ('DEMO-10', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-11', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-12', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-13', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-14', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-15', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-16', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-17', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-18', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-19', 'Quest 2', 'in-mdm', 'beschikbaar', 10, 'Gedeeld softwarepakket via MDM.'), ('DEMO-20', 'Quest 3S', 'in-mdm', 'beschikbaar', 100, 'Gedeeld softwarepakket via MDM.'), ('DEMO-21', 'Quest 3S', 'buiten-mdm', 'beschikbaar', 100, 'Afzonderlijk geïnstalleerde apps; geen gedeeld MDM-pakket.'), ('DEMO-22', 'Quest 2', 'buiten-mdm', 'controleren', 40, 'Eerst controleren voordat het toestel kan worden uitgeleend.'), ('DEMO-23', 'Quest 2', 'buiten-mdm', 'uitgeleend', 40, 'Handmatig op uitgeleend gezet op dit tabblad.'), ('DEMO-24', '', 'onzeker', 'niet-uitleenbaar', 999, 'Code gereserveerd; nog geen toestel gekoppeld.'), ('DEMO-25', '', 'onzeker', 'niet-uitleenbaar', 999, 'Code gereserveerd; nog geen toestel gekoppeld.')]
INSTALLED = {f"DEMO-{code:02}":[APPS[i] for i in indices] for code,indices in {1: [0, 1, 4, 7, 10, 11, 14, 19], 2: [0, 1, 2, 4, 8, 12, 15, 20], 3: [0, 1, 2, 4, 9, 13, 16, 21], 4: [0, 4, 7, 14, 17, 22], 5: [0, 3, 4, 5, 8, 15, 18, 23], 6: [0, 1, 4, 10, 16, 24], 7: [0, 1, 11, 17, 25], 8: [0, 3, 12, 18, 26], 21: [0, 9, 14, 19, 27, 28], 22: [0, 4, 10, 15, 20, 29], 23: [0, 1, 11, 16, 21, 30]}.items()}
MDM_PRESET = [APPS[i] for i in [10,11,12,13,23]]
for code,model,mdm,status,priority,note in HEADSETS:
    if mdm=='in-mdm': INSTALLED[code]=list(MDM_PRESET)
# Populaire fictieve apps komen ook buiten het gedeelde Software via MDM terug.
for number in [1,2,3,4,5,21]:
    apps = INSTALLED[f'DEMO-{number:02}']
    if APPS[23] not in apps: apps.append(APPS[23])
for number in [1,2,3,4,5,6,7,8,21,22]:
    apps = INSTALLED[f'DEMO-{number:02}']
    for index in [28,29]:
        if APPS[index] not in apps: apps.append(APPS[index])
UNKNOWN_INSTALL = {'DEMO-09'}
SEED_TEST_RESERVATIONS = True
TEST_RESERVATIONS = []

def configure_reservations(day):
    records = [
        ('DEMO-02',9,11,'gereserveerd','Overlapt het gekozen tijdvak van 10:00 tot 12:00.'),
        ('DEMO-03',9,12,'terug','Teruggebracht; blokkeert de uitleen niet.'),
        ('DEMO-04',10,12,'geannuleerd','Geannuleerd; blokkeert de uitleen niet.'),
        ('DEMO-05',14,16,'gereserveerd','Reservering voor later op de dag; beschikbaar van 10:00 tot 12:00.'),
        ('DEMO-02',10,13,'uitgeleend','Overlapt de eerste reservering; laat de waarschuwing voor een dubbele boeking zien.'),
    ]
    return [(f'DEMORES-{i:03d}',code,day+timedelta(hours=start),day+timedelta(hours=end),
             f'Demolener {chr(64+i)}','Demomedewerker',status,note)
            for i,(code,start,end,status,note) in enumerate(records,1)]

def excel_formula(formula):
    """Invariant OOXML syntax, including dynamic-function and local-name prefixes."""
    formula = formula.replace(';', ',')
    variables = ['app','v0','t0','vanaf','tot','codes','model','mdm','status','straf','kolom',
                 'aanwezig','conflict','geschikt','tabel','gefilterd','sleutel','meenemen',
                 'bruikbaar','toon','reden']
    # Do not replace table column names or text literals.
    parts = re.split(r'("[^"]*"|\[[^\]]*\])', formula)
    for i in range(0,len(parts),2):
        for name in variables:
            parts[i] = re.sub(r'\b'+name+r'\b','_xlpm.'+name,parts[i])
    formula = ''.join(parts)
    for name in ['LET','XLOOKUP','HSTACK','VSTACK','DROP','SORTBY']:
        formula = re.sub(r'\b'+name+r'\(', '_xlfn.'+name+'(', formula)
    formula = re.sub(r'\btblInstallaties\b(?!\[)', 'tblInstallaties[]', formula)
    return formula.replace('FILTER(', '_xlfn._xlws.FILTER(')

LIST2_FORMULA = '=LET(\n  app; B3;\n  v0; IF(B4=""; NOW(); B4);\n  t0; IF(B5=""; IF(B4=""; v0; B4+1); B5);\n  vanaf; MIN(v0; t0);\n  tot; MAX(v0; t0);\n  codes; tblHeadsets[headset-code];\n  model; tblHeadsets[model];\n  status; tblHeadsets[status];\n  mdm; tblHeadsets[mdm-status];\n  straf; tblHeadsets[uitleenvolgorde];\n  kolom; MATCH(app; tblInstallaties[#Headers]; 0);\n  aanwezig; IFERROR(XLOOKUP(codes; tblInstallaties[headset-code]; INDEX(tblInstallaties; 0; kolom)); "nee");\n  conflict; COUNTIFS(tblReserveringen[headset-code]; codes; tblReserveringen[status]; "gereserveerd"; tblReserveringen[startdatum-tijd]; "<"&tot; tblReserveringen[einddatum-tijd]; ">"&vanaf)\n          + COUNTIFS(tblReserveringen[headset-code]; codes; tblReserveringen[status]; "uitgeleend"; tblReserveringen[startdatum-tijd]; "<"&tot; tblReserveringen[einddatum-tijd]; ">"&vanaf);\n  geschikt; (aanwezig="ja")*(status="beschikbaar")*(mdm<>"planning-negeren")*(conflict=0);\n  toon; (aanwezig="ja")*(1-geschikt);\n  reden; IF(status<>"beschikbaar"; status; IF(conflict>0; "gereserveerd/uitgeleend in dit tijdvak"; IF(mdm="planning-negeren"; "planning-negeren"; "")));\n  tabel; HSTACK(codes; model; status; reden);\n  gefilterd; FILTER(tabel; toon; "Geen andere headset met deze software");\n  sleutel; FILTER(straf; toon; 0);\n  SORTBY(gefilterd; sleutel; 1)\n)'

def build_advice(ws, day):
    ws['A1']='VR-uitleenplanner, fictieve demo'
    ws['A1'].font=Font(size=16,bold=True,color='1F4E78')
    ws['A3'],ws['B3']='software',SUITE
    ws['A4'],ws['B4']='startdatum-tijd',day+timedelta(hours=10)
    ws['A5'],ws['B5']='einddatum-tijd',day+timedelta(hours=12)
    ws.merge_cells('B3:F3')
    for address in ['B4','B5']: ws[address].number_format=DT_FMT
    ws.merge_cells('C4:F4'); ws['C4']='Leeg = nu. Alleen start = 24 uur vanaf de start.'
    ws.merge_cells('C5:F5'); ws['C5']='Kies een eindtijd na de starttijd.'
    ws['A8']='beste headset'; ws['B8']='=IF(OR($A$13="",$A$13=0),"",$A$13)'
    ws.merge_cells('B8:F8')
    ws['A9']='waarschuwing'; ws.merge_cells('B9:F10')
    ws['B9'].alignment=Alignment(wrap_text=True,vertical='center')
    ws['B9'].font=Font(bold=True,color='9C0006')
    for cell in ['A3','A4','A5','A8','A9']:
        ws[cell].font=BOLD; ws[cell].fill=SUBHEADER_FILL
    for cell in ['B3','B4','B5']: ws[cell].fill=LIGHT_YELLOW
    for i,h in enumerate(['headset-code','model','mdm-status','status','software-aanwezig','uitleenvolgorde'],1): ws.cell(12,i,h)
    style_header_row(ws,12,6)
    for address,formula in [('A13',ADVICE_FORMULA),('B9',WARNING_FORMULA),('H13',LIST2_FORMULA)]:
        ws[address]=ArrayFormula(ref=address,text=excel_formula(formula))
    dv_list(ws,'B3','SoftwareLijst'); dv_datetime(ws,'B4')
    dv=DataValidation(type='custom',formula1='OR(B5="",B4="",AND(ISNUMBER(B5),B5>B4))',allow_blank=True)
    dv.showErrorMessage=True; dv.errorStyle='stop'; dv.error='Kies een eindtijd na de starttijd.'
    ws.add_data_validation(dv); dv.add('B5')
    cf_status(ws,'C13:C72'); cf_headset_status(ws,'D13:D72'); cf_yes_no(ws,'E13:E72')
    ws.conditional_formatting.add('B9',FormulaRule(formula=['$B$9<>""'],fill=LIGHT_RED))
    set_widths(ws,{'A':20,'B':23,'C':20,'D':20,'E':22,'F':20})
    ws.row_dimensions[3].height=24; ws.row_dimensions[12].height=32
    ws['H11']='Heeft de software, niet beschikbaar in dit tijdvak'
    ws['H11'].font=BOLD
    ws.merge_cells('H11:K11')
    for i,h in enumerate(['headset-code','model','status','reden'],8):
        c=ws.cell(12,i,h); c.fill=HEADER_FILL; c.font=WHITE_BOLD
        c.alignment=Alignment(horizontal='center',vertical='center',wrap_text=True)
    set_widths(ws,{'G':4,'H':18,'I':13,'J':20,'K':44})
    cf_headset_status(ws,'J13:J72')
    for r in range(13,73):
        ws.cell(r,11).alignment=Alignment(wrap_text=True,vertical='center')
        ws.row_dimensions[r].height=30
    ws.freeze_panes='A13'

def build_documentation(ws, day):
    rows=[
      ('VR-uitleenplanner','Portfolioadaptatie met uitsluitend fictieve gegevens.'),
      ('Demodatum',day.strftime('%d-%m-%Y')+', van 10:00 tot 12:00. Deze vaste datum blijft bruikbaar.'),
      ('Werkwijze','Kies software en tijdvak op Uitleenadvies. Registreer een reservering op Reserveringen.'),
      ('Volgorde','Een lager getal betekent eerder uitlenen. Het toestel moet beschikbaar zijn, de app hebben en vrij zijn in het gekozen tijdvak. Planning-negeren sluit het uit.'),
      ('Actieve reserveringen','Reserveringen met status gereserveerd of uitgeleend blokkeren de uitleen. Terug en geannuleerd niet. Aansluitende tijdvakken overlappen niet.'),
      ('Suite en modules','De suite en elke module hebben een eigen kolom op Installaties. Een module telt alleen als in die kolom ja staat.'),
      ('Onbekende installatie','Een onzekere installatie telt niet mee. Software-overzicht laat zien welke apps aanwezig zijn, niet of een toestel beschikbaar is.'),
      ('Laatste headset','Er verschijnt een waarschuwing als nog maar één headset beschikbaar is en advies-meenemen voor die app op ja staat.'),
      ('Dubbele boeking','Twee actieve overlappende reserveringen voor hetzelfde toestel geven DUBBELE BOEKING.'),
      ('Basisscenario','Interne VR-suite: DEMO-01, DEMO-03, DEMO-04, DEMO-05 en DEMO-21. Rechts staan zes uitgesloten toestellen.'),
      ('Module proberen','Kennismaking: DEMO-01 en DEMO-03. Besluitvorming: alleen DEMO-05, met waarschuwing.'),
      ('Geen geschikte headset','Ruimtereis Demo: geen resultaat. De onbekende installaties worden niet als ja behandeld.'),
      ('Tijdvak aanpassen','Besluitvorming van 14:00 tot 15:00: geen geschikte headset en geen laatste-headsetwaarschuwing.'),
      ('Tweede lijst','Rechts staan toestellen die de app hebben maar niet beschikbaar zijn, met de reden. Deze lijst is altijd zichtbaar. Onzekere installaties staan in geen van beide lijsten.'),
      ('Software via MDM','Elf in-mdm-toestellen hebben hetzelfde pakket van vijf apps. De overige toestellen hebben een eigen selectie.'),
      ('Prioriteiten','Quest 2 in-mdm: 10; buiten-mdm: 40; onzeker: 60; Quest 3S: 100. Afwijkingen zijn per toestel instelbaar.'),
      ('Onderhoud','Software!G3 controleert appnamen; Headsets!J2 controleert codes. Gebruik de keuzelijsten. In Log kun je wijzigingen bijhouden; voeg alleen nieuwe regels toe.'),
      ('Uitbreidingsgrenzen','Headsets: tabel tot rij 60. Software: rij 80. Installatie-invoer: tot AZ60. Overzichtopmaak: tot BZ300. Breid tabel, formules en opmaak samen uit.'),
      ('Invoer','Gele velden op Uitleenadvies zijn invoer. Bewerk geen formulecellen. Reserveringen: gebruik de lege tabelregels tot rij 204.'),
      ('Headset toevoegen','Voeg dezelfde unieke code aan Headsets en Installaties toe, binnen de tabellen. Controleer de controlecel op Headsets.'),
      ('App toevoegen','Voeg een rij aan Software en een identiek benoemde kolom aan de tabel Installaties toe. Vul ja, nee of onzeker in.'),
      ('Actueel gebruik','Nu-in-gebruik kijkt naar het huidige moment. Uitleenadvies kijkt naar het tijdvak dat je invult; bij openen staat dit op de demodatum.'),
      ('Herkomst','Kevin stuurde het oorspronkelijke probleemoplossingsproces aan en werkte samen met Claude. Claude koos en implementeerde de Python/Excel-werkwijze.'),
      ('Portfolioadaptatie','Later met Codex aangepast voor het portfolio: nieuwe voorbeeldgegevens en een script dat alle formules invoegt. De uitleenregels zijn behouden.'),
      ('Correctie','De oude template waarschuwde ook bij nul beschikbare headsets. Deze demo gebruikt de bestaande scriptcorrectie: precies één.'),
      ('Excel','Vereist Microsoft 365 met dynamische matrixformules. Excel berekent bij openen; geen formules plakken. Zie README voor uitgevoerde controles.'),
    ]
    for row in rows: ws.append(row)
    style_header_row(ws,1,2); set_widths(ws,{'A':26,'B':110})
    for row in ws:
        for c in row: c.alignment=Alignment(wrap_text=True,vertical='center')
        ws.row_dimensions[row[0].row].height=42
    ws.append(['Formules herstellen','Hef bladbeveiliging tijdelijk op. Kopieer de bijbehorende formule hieronder naar de formulebalk van de doelcel. Gebruik komma’s in plaats van puntkomma’s als jouw Excel dat vereist. Beveilig het blad daarna opnieuw.'])
    ws.row_dimensions[ws.max_row].height=48
    ws.cell(ws.max_row,2).alignment=Alignment(wrap_text=True,vertical='top')
    for label,formula in [('Uitleenadvies!A13',ADVICE_FORMULA),('Uitleenadvies!B9',WARNING_FORMULA),('Uitleenadvies!H13',LIST2_FORMULA),('Software-overzicht!A2',OVERZICHT_FORMULA)]:
        ws.append([label,re.sub(r'\s+',' ',formula)]); cell=ws.cell(ws.max_row,2)
        cell.data_type='s'; cell.number_format='@'; cell.alignment=Alignment(wrap_text=True,vertical='top')
        ws.row_dimensions[ws.max_row].height=409 if label!='Software-overzicht!A2' else 72

def add_dynamic_metadata(raw):
    """Mark array anchors as dynamic arrays, rather than legacy CSE formulas."""
    ns='http://schemas.openxmlformats.org/spreadsheetml/2006/main'
    metadata=f'''<metadata xmlns="{ns}" xmlns:xda="http://schemas.microsoft.com/office/spreadsheetml/2017/dynamicarray"><metadataTypes count="1"><metadataType name="XLDAPR" minSupportedVersion="120000" copy="1" pasteAll="1" pasteValues="1" merge="1" splitFirst="1" rowColShift="1" clearFormats="1" clearComments="1" assign="1" coerce="1" cellMeta="1"/></metadataTypes><futureMetadata name="XLDAPR" count="1"><bk><extLst><ext uri="{{bdbb8cdc-fa1e-496e-a857-3c3f30c029c3}}"><xda:dynamicArrayProperties fDynamic="1" fCollapsed="0"/></ext></extLst></bk></futureMetadata><cellMetadata count="1"><bk><rc t="1" v="0"/></bk></cellMetadata></metadata>'''
    output=BytesIO()
    with ZipFile(BytesIO(raw)) as source, ZipFile(output,'w',ZIP_DEFLATED) as target:
        for name in source.namelist():
            data=source.read(name)
            if name.startswith('xl/worksheets/sheet') and name.endswith('.xml'):
                # Only formula anchors receive the metadata index.
                data=re.sub(rb'(<c\b[^>]*)(><f\b[^>]*t="array")',rb'\1 cm="1"\2',data)
            elif name=='[Content_Types].xml':
                data=data.replace(b'</Types>',b'<Override PartName="/xl/metadata.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheetMetadata+xml"/></Types>')
            elif name=='xl/_rels/workbook.xml.rels':
                data=data.replace(b'</Relationships>',b'<Relationship Id="rIdDynamicMetadata" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sheetMetadata" Target="metadata.xml"/></Relationships>')
            target.writestr(name,data)
        target.writestr('xl/metadata.xml',metadata)
    return output.getvalue()

def build(output, demo_date):
    global TEST_RESERVATIONS
    day=datetime.strptime(demo_date,'%Y-%m-%d')
    TEST_RESERVATIONS=configure_reservations(day)
    wb=Workbook(); wb.remove(wb.active)
    for name in ['Uitleenadvies','Reserveringen','Headsets','Installaties','Software-overzicht','Software','Documentatie','Log']: wb.create_sheet(name)
    build_headsets(wb['Headsets']); build_installaties(wb['Installaties']); build_software(wb['Software'])
    build_reserveringen(wb['Reserveringen']); build_advice(wb['Uitleenadvies'],day)
    # Empty reservation rows remain available without misleading pre-filled IDs.
    for r in range(5+len(TEST_RESERVATIONS),15): wb['Reserveringen'].cell(r,1).value=None
    build_documentation(wb['Documentatie'],day); build_log(wb['Log'])
    for c,v in enumerate([day,'DEMO-01','overig','Demomedewerker','demonstratiebestand aangemaakt.'],1): wb['Log'].cell(2,c,v)
    overview=wb['Software-overzicht']; overview['A1']='Afgeleid van Installaties; niet hier typen.'
    overview['A2']=ArrayFormula(ref='A2',text=excel_formula(OVERZICHT_FORMULA))
    set_widths(overview,{'A':42,**{get_column_letter(i):15 for i in range(2,len(HEADSETS)+2)}})
    style_header_row(overview,2,len(HEADSETS)+1)
    cf_yes_no(overview,'B3:BZ300'); overview.freeze_panes='B3'
    overview.merge_cells(f'A1:{get_column_letter(len(HEADSETS)+1)}1')
    overview.conditional_formatting.add('B2:BZ2',FormulaRule(formula=['B2<>""'],fill=HEADER_FILL,font=WHITE_BOLD))
    overview.conditional_formatting.add('A3:A300',FormulaRule(formula=['AND($A3<>"",MOD(ROW(),2)=1)'],fill=SUBHEADER_FILL))
    wb.defined_names['SoftwareLijst']=DefinedName('SoftwareLijst',attr_text='Software!$A$2:INDEX(Software!$A:$A,COUNTA(Software!$A:$A))')
    wb.defined_names['HeadsetLijst']=DefinedName('HeadsetLijst',attr_text='Headsets!$A$2:INDEX(Headsets!$A:$A,COUNTA(Headsets!$A:$A))')
    wb['Software'].column_dimensions['A'].width=42
    wb['Software'].row_dimensions[2].height=42
    wb['Installaties'].row_dimensions[1].height=60
    wb['Headsets'].row_dimensions[1].height=34
    wb['Headsets'].column_dimensions['F'].width=55
    for r in range(2,len(HEADSETS)+2):
        wb['Headsets'].cell(r,8,day)
        wb['Headsets'].cell(r,6).alignment=Alignment(wrap_text=True,vertical='center')
        wb['Headsets'].row_dimensions[r].height=32
    wb['Reserveringen'].row_dimensions[2].height=32
    wb['Reserveringen'].row_dimensions[4].height=32
    wb['Reserveringen'].column_dimensions['I'].width=23
    for r in range(5,10):
        wb['Reserveringen'].cell(r,8).alignment=Alignment(wrap_text=True,vertical='center')
        wb['Reserveringen'].row_dimensions[r].height=34
    for ws in wb:
        if ws.freeze_panes is None: setup(ws)
        ws.sheet_view.showGridLines=False
    # Preserve the template's protection of calculated views (no password).
    for cell in ['B3','B4','B5']:
        wb['Uitleenadvies'][cell].protection=Protection(locked=False)
    wb['Uitleenadvies'].protection.sheet=True
    overview.protection.sheet=True
    wb.properties.creator='Portfolio demo'; wb.properties.lastModifiedBy='Portfolio demo'
    wb.properties.title='VR-uitleenplanner, fictieve portfolioadaptatie'
    wb.properties.description='Alle toestellen, personen en reserveringen zijn fictief.'
    wb.calculation.fullCalcOnLoad=True; wb.calculation.forceFullCalc=True; wb.calculation.calcMode='auto'
    buffer=BytesIO(); wb.save(buffer)
    # Exclusive creation prevents overwriting an open workbook or an existing snapshot.
    with output.open('xb') as handle: handle.write(add_dynamic_metadata(buffer.getvalue()))
    return output

if __name__=='__main__':
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--demo-date',default=DEMO_DATE,help='Demodatum YYYY-MM-DD')
    parser.add_argument('--output',type=Path,default=Path('vr-uitleenplanner-demo.generated.xlsx'))
    args=parser.parse_args()
    if not args.output.name.endswith('.generated.xlsx'):
        parser.error('Routine-uitvoer moet eindigen op .generated.xlsx; maak snapshots pas na verificatie.')
    print(build(args.output,args.demo_date))
