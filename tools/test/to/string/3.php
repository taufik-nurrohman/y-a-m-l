<?php

return array(
  'asdf-1' => array(
    array(
      "", 'asdf'
    ),
    array(
      "''", "'asdf'"
    ),
    array(
      '""', '"asdf"'
    ),
    array(
      ' asdf asdf',
      'asdf asdf ',
      'asdf asdf'
    )
  ),
  'asdf-2' => array(
    array(
      "\nasdf asdf", "asdf asdf\n",
      "\nasdf\nasdf", "asdf\nasdf\n",
      "asdf\n\nasdf", "asdf\n\nasdf\n"
    )
  ),
  'asdf-3' => array(
    array(
      '!asdf', 'asdf!asdf', 'asdf!',
      '#asdf', 'asdf#asdf', 'asdf#', '# asdf', 'asdf # asdf', 'asdf #',
      '&asdf', 'asdf&asdf', 'asdf&', '& asdf', 'asdf & asdf', 'asdf &',
      '*asdf', 'asdf*asdf', 'asdf*', '* asdf', 'asdf * asdf', 'asdf *',
      '+asdf', 'asdf+asdf', 'asdf+', '+ asdf', 'asdf + asdf', 'asdf +',
      ',asdf', 'asdf,asdf', 'asdf,', ', asdf', 'asdf , asdf', 'asdf ,',
      '-asdf', 'asdf-asdf', 'asdf-', '- asdf', 'asdf - asdf', 'asdf -',
      '.asdf', 'asdf.asdf', 'asdf.', '. asdf', 'asdf . asdf', 'asdf .',
      '1asdf', 'asdf1asdf', 'asdf1', '1 asdf', 'asdf 1 asdf', 'asdf 1',
      ':asdf', 'asdf:asdf', 'asdf:', ': asdf', 'asdf : asdf', 'asdf :',
      '@asdf', 'asdf@asdf', 'asdf@',
      '[asdf', 'asdf[asdf', 'asdf[',
      ']asdf', 'asdf]asdf', 'asdf]',
      '{asdf', 'asdf{asdf', 'asdf{',
      '}asdf', 'asdf}asdf', 'asdf}',
    )
  ),
  'asdf-4' => array(
    array(
      '.1', '+.1', '-.1',
      '0.1', '+0.1', '-0.1',
      '1', '+1', '-1',
    )
  ),
  'asdf-5' => array(
    array(
      'asdf: asdf'
    )
  )
);